<?php

namespace Tests\Demo;

use App\Models\Logbook;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Builds a static, read-only demo of the app (sample data, every page per role) for GitHub Pages.
 * Run: DEMO_OUT=../demo-site php vendor/bin/phpunit tests/Demo/DemoExportTest.php, then copy
 * public/build, public/images, public/favicon.ico and tests/Demo/site/* into that folder.
 */
class DemoExportTest extends TestCase
{
    use RefreshDatabase;

    private string $out;

    /** @var array<string, list<string>> files exported per role, for link rewriting */
    private array $exported = [];

    public function test_export_demo_site(): void
    {
        if (! getenv('DEMO_OUT')) {
            $this->markTestSkipped('Set DEMO_OUT to the folder the demo should be written to.');
        }
        $this->out = rtrim(getenv('DEMO_OUT'), '/\\');

        config(['logbook.demo' => true]);
        $this->seed(DemoSeeder::class);
        $coordinator = User::where('role', 'coordinator')->firstOrFail();
        $supervisor = User::where('username', 'dr.aisyah')->firstOrFail();
        $student = User::where('username', 'A192910')->firstOrFail();

        $students = User::where('role', 'student')->orderBy('name')->get();
        $allLogbooks = Logbook::orderBy('id')->pluck('id')->all();
        $ownLogbooks = $student->logbooks()->orderBy('week_no')->pluck('id')->all();

        $pages = [
            'student' => [$student, array_merge(
                ['/dashboard' => 'dashboard', '/logbooks' => 'logbooks', '/logbooks/create' => 'new-entry', '/logbooks/report' => 'report', '/profile' => 'profile'],
                collect($ownLogbooks)->mapWithKeys(fn ($id) => ["/logbooks/{$id}" => "logbook-{$id}"])->all(),
            )],
            'supervisor' => [$supervisor, array_merge(
                ['/dashboard' => 'dashboard', '/logbooks' => 'logbooks', '/students' => 'students', '/reports' => 'reports', '/profile' => 'profile'],
                collect($allLogbooks)->mapWithKeys(fn ($id) => ["/logbooks/{$id}" => "logbook-{$id}"])->all(),
                $students->mapWithKeys(fn ($s) => ["/logbooks/report?student={$s->id}" => "report-{$s->id}"])->all(),
            )],
            'coordinator' => [$coordinator, array_merge(
                ['/dashboard' => 'dashboard', '/logbooks' => 'logbooks', '/admin/users' => 'users', '/admin/semesters' => 'semesters',
                    '/admin/users/import' => 'import', '/reports' => 'reports', '/profile' => 'profile'],
                collect($allLogbooks)->mapWithKeys(fn ($id) => ["/logbooks/{$id}" => "logbook-{$id}"])->all(),
                $students->mapWithKeys(fn ($s) => ["/logbooks/report?student={$s->id}" => "report-{$s->id}"])->all(),
            )],
        ];

        foreach ($pages as $role => [, $map]) {
            $this->exported[$role] = $map;
        }

        foreach ($pages as $role => [$user, $map]) {
            @mkdir("{$this->out}/{$role}", 0777, true);
            foreach ($map as $url => $name) {
                $html = $this->actingAs($user)->withSession(['demo_bar' => true])->get($url)->assertOk()->getContent();
                file_put_contents("{$this->out}/{$role}/{$name}.html", $this->rewrite($html, $role));
            }
        }

        // The landing page (the Laravel welcome page) and the login page.
        auth()->logout();
        foreach (['/' => 'index', '/login' => 'login'] as $url => $name) {
            $html = $this->get($url)->assertOk()->getContent();
            file_put_contents("{$this->out}/{$name}.html", $this->rewrite($html, null));
        }
    }

    /** Point links at the exported files; anything not exported shows a "not in the demo" note. */
    private function rewrite(string $html, ?string $role): string
    {
        $prefix = $role ? '../' : '';
        $base = '(?:'.preg_quote(rtrim(config('app.url'), '/'), '/').'|http:\/\/localhost)';

        $html = preg_replace('/<input type="hidden" name="_token"[^>]*>/', '', $html);
        $html = preg_replace('/<meta name="csrf-token"[^>]*>/', '', $html);

        // Forms: logout returns to the landing page, everything else is caught by demo.js.
        $html = preg_replace_callback('/action="('.$base.'[^"]*)"/', function ($m) use ($prefix) {
            $path = parse_url(html_entity_decode($m[1]), PHP_URL_PATH);

            return $path === '/logout' ? 'action="'.$prefix.'index.html" data-demo-logout' : 'action="#"';
        }, $html);

        $html = preg_replace_callback('/href="('.$base.'[^"]*)"/', function ($m) use ($role, $prefix) {
            $target = $this->map(html_entity_decode($m[1]), $role, $prefix);

            return $target === null ? 'href="#" data-demo-off' : 'href="'.htmlspecialchars($target).'"';
        }, $html);

        // Any other absolute URL (src, onclick, srcset).
        $html = preg_replace_callback('/'.$base.'[^"\'\s<>)]*/', function ($m) use ($role, $prefix) {
            return $this->map(html_entity_decode($m[0]), $role, $prefix) ?? '#';
        }, $html);

        $demo = '<link rel="stylesheet" href="'.$prefix.'demo.css"><script src="'.$prefix.'demo.js" defer></script>';

        return str_replace('</head>', $demo."\n</head>", $html);
    }

    private function map(string $url, ?string $role, string $prefix): ?string
    {
        $parts = parse_url($url);
        $path = $parts['path'] ?? '/';
        $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';
        parse_str($parts['query'] ?? '', $query);

        if (preg_match('#^/(build|images)/#', $path) || $path === '/favicon.ico') {
            return $prefix.ltrim($path, '/');
        }
        if ($path === '/') {
            return $prefix.'index.html';
        }
        if ($role === null) {
            return $path === '/login' ? 'login.html' : null;
        }

        $map = $this->exported[$role];
        if ($path === '/login') {
            $path = '/dashboard';
        }
        $key = $path === '/logbooks/report' && isset($query['student']) ? "/logbooks/report?student={$query['student']}" : $path;

        return isset($map[$key]) ? $map[$key].'.html'.$fragment : null;
    }
}
