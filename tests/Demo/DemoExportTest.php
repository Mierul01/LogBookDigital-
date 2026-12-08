<?php

namespace Tests\Demo;

use App\Models\Logbook;
use App\Models\LogbookEvent;
use App\Models\Semester;
use App\Models\User;
use App\Notifications\LogbookActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Builds a static, read-only demo of the app (sample data, every page per role) for GitHub Pages.
 * Run: DEMO_OUT=../demo-site php vendor/bin/phpunit tests/Demo/DemoExportTest.php, then copy
 * public/build, public/images, public/favicon.ico and tests/Demo/site/* (with the shots folder) into that folder.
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

        [$coordinator, $supervisor, $student] = $this->buildSampleData();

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
                $html = $this->actingAs($user)->get($url)->assertOk()->getContent();
                file_put_contents("{$this->out}/{$role}/{$name}.html", $this->rewrite($html, $role));
            }
        }

        // The login page, for the landing page's "sign-in screen" link.
        auth()->logout();
        $login = $this->get('/login')->assertOk()->getContent();
        file_put_contents("{$this->out}/login.html", $this->rewrite($login, null));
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
        if ($role === null) {
            return $path === '/login' ? 'login.html' : null;
        }

        $map = $this->exported[$role];
        if ($path === '/' || $path === '/login') {
            $path = '/dashboard';
        }
        $key = $path === '/logbooks/report' && isset($query['student']) ? "/logbooks/report?student={$query['student']}" : $path;

        return isset($map[$key]) ? $map[$key].'.html'.$fragment : null;
    }

    /** @return array{0: User, 1: User, 2: User} */
    private function buildSampleData(): array
    {
        $this->seed();

        $semester = Semester::current();
        $coordinator = User::where('role', 'coordinator')->firstOrFail();
        $supervisor = User::where('username', 'dr.aisyah')->firstOrFail();
        $amirul = User::where('username', 'A192910')->firstOrFail();
        $nurul = User::where('username', 'A192911')->firstOrFail();

        // Sample addresses only: nothing that could be a real person's mailbox.
        $coordinator->update(['email' => 'fyp.coordinator@example.com']);
        $supervisor->update(['email' => 'aisyah.rahman@example.com']);
        $amirul->update(['email' => 'a192910@example.com']);
        $nurul->update(['email' => 'a192911@example.com']);

        $siti = User::factory()->supervisedBy($supervisor)->create(['username' => 'A192915', 'name' => 'Siti Nur Aisyah Kamal', 'email' => 'a192915@example.com']);
        $lim = User::factory()->supervisedBy($supervisor)->create(['username' => 'A192918', 'name' => 'Lim Wei Jie', 'email' => 'a192918@example.com']);
        $siti->projects()->create(['semester_id' => $semester->id, 'title' => 'Mobile app for booking UKM sports facilities', 'stage' => 'FYP1']);
        $lim->projects()->create(['semester_id' => $semester->id, 'title' => 'Library seat finder using IoT sensors', 'stage' => 'FYP1']);

        $amirulWeeks = [
            4 => ['approved', 'Built the login page and role-based access for students and supervisors.', 'Login and roles done.', 'None.', 'Start the weekly entry form.', 'online'],
            5 => ['revision', 'Started the weekly entry form and the signature pad.', 'Form half done.', 'Signature looks blurry on phones.', 'Finish the form and test on a phone.', 'face_to_face'],
        ];
        foreach ($amirulWeeks as $week => [$status, $progress, $current, $problem, $next, $mode]) {
            Logbook::factory()->for($amirul, 'student')->create([
                'semester_id' => $semester->id, 'week_no' => $week, 'status' => $status,
                'progress' => $progress, 'current_status' => $current, 'problem' => $problem, 'next_week_task' => $next, 'meeting_mode' => $mode,
                'supervisor_comment' => $status === 'approved' ? 'Clear progress. Well done.' : 'Please explain how you will fix the blurry signature on phones.',
            ]);
        }

        $sitiWeeks = [
            1 => ['approved', 'Met supervisor to agree on the project scope and the list of facilities.'],
            2 => ['approved', 'Interviewed the sports centre staff about the current booking process.'],
            3 => ['approved', 'Drew the use-case diagram and the first screen sketches.'],
            4 => ['approved', 'Designed the database: facilities, time slots and bookings.'],
            5 => ['pending', 'Built the facility list screen and connected it to the API.'],
        ];
        foreach ($sitiWeeks as $week => [$status, $progress]) {
            Logbook::factory()->for($siti, 'student')->create([
                'semester_id' => $semester->id, 'week_no' => $week, 'status' => $status, 'progress' => $progress,
                'supervisor_comment' => $status === 'approved' ? 'Good. Keep going.' : null,
            ]);
        }
        foreach ([1 => 'Chose the sensor kit and agreed on the pilot floor.', 2 => 'Tested two distance sensors on one study table.'] as $week => $progress) {
            Logbook::factory()->for($lim, 'student')->create([
                'semester_id' => $semester->id, 'week_no' => $week, 'status' => 'approved', 'progress' => $progress, 'supervisor_comment' => 'Noted.',
            ]);
        }

        // Realistic wording for the other fields of Siti's and Lim's entries.
        $detail = [
            $siti->id => [
                1 => ['Scope agreed: court, hall and pool bookings.', 'Not sure if payment should be in scope.', 'Interview the sports centre staff.'],
                2 => ['Requirements list drafted from the interview.', 'Staff use a paper book, so past data is limited.', 'Draw the use-case diagram and first sketches.'],
                3 => ['Use-case diagram and four screen sketches done.', 'None.', 'Design the database.'],
                4 => ['Database design reviewed and approved.', 'Time slots overlap for shared courts.', 'Build the facility list screen.'],
                5 => ['Facility list screen works with sample data.', 'API is slow on the campus Wi-Fi.', 'Add the booking form and confirmation.'],
            ],
            $lim->id => [
                1 => ['Sensor kit ordered; pilot on level 2 of the library.', 'Need permission from the library office.', 'Test two sensor types on one table.'],
                2 => ['Ultrasonic sensor is more accurate than infrared.', 'Sensors miss people sitting very still.', 'Draft the seat status dashboard.'],
            ],
        ];
        foreach ($detail as $studentId => $weeks) {
            foreach ($weeks as $week => [$current, $problem, $next]) {
                Logbook::where('student_id', $studentId)->where('week_no', $week)
                    ->update(['current_status' => $current, 'problem' => $problem, 'next_week_task' => $next]);
            }
        }

        // Realistic dates, signatures and history on every entry.
        $studentSign = $this->signature(1);
        $supervisorSign = $this->signature(2);
        foreach (Logbook::with('student')->get() as $logbook) {
            $submitted = $semester->weekStart($logbook->week_no)->addDays(4)->setTime(16, 20);
            // One late example: Lim's week 2 was written after its deadline.
            if ($logbook->student_id === $lim->id && $logbook->week_no === 2) {
                $submitted = $semester->dueAt(2)->addDays(2)->setTime(10, 5);
            }
            $reviewed = $logbook->status === 'approved' ? $submitted->copy()->addDays(1)->setTime(9, 40) : null;

            $logbook->forceFill([
                'entry_date' => $submitted->copy()->startOfDay(),
                'created_at' => $submitted, 'updated_at' => $reviewed ?? $submitted, 'submitted_at' => $submitted,
                'student_signature' => $studentSign,
                'supervisor_signature' => $logbook->status === 'approved' ? $supervisorSign : null,
                'reviewed_at' => $reviewed,
            ])->saveQuietly();

            $this->event($logbook, 'submitted', $logbook->student, $submitted);
            if ($logbook->status === 'approved') {
                $this->event($logbook, 'approved', $supervisor, $reviewed, $logbook->supervisor_comment);
            } elseif ($logbook->status === 'revision') {
                $this->event($logbook, 'sent_back', $supervisor, $submitted->copy()->addDay(), $logbook->supervisor_comment);
            }
        }

        // A few notifications for the bell and "Recent activity".
        $w4 = $amirul->logbooks()->where('week_no', 4)->first();
        $w5 = $amirul->logbooks()->where('week_no', 5)->first();
        $sitiW5 = $siti->logbooks()->where('week_no', 5)->first();
        $amirul->notify(new LogbookActivity($w4, 'approved', 'Week 4 was approved and signed.'));
        $amirul->notify(new LogbookActivity($w5, 'revision', 'Week 5 was sent back. Please read the comment and fix it.'));
        $supervisor->notify(new LogbookActivity($sitiW5, 'submitted', 'Siti Nur Aisyah Kamal submitted week 5.'));
        $supervisor->notify(new LogbookActivity($w5, 'submitted', 'Muhamad Amirul Aiman submitted week 5.'));
        foreach ([$amirul, $supervisor] as $user) {
            $user->notifications()->get()->each(fn ($n, $i) => $n->forceFill(['created_at' => now()->subHours(3 + $i * 20)])->save());
        }

        return [$coordinator, $supervisor, $amirul];
    }

    private function event(Logbook $logbook, string $action, User $by, Carbon $at, ?string $note = null): void
    {
        $event = new LogbookEvent(['logbook_id' => $logbook->id, 'user_id' => $by->id, 'action' => $action, 'note' => $note]);
        $event->created_at = $at;
        $event->save();
    }

    /** A hand-drawn-looking signature as a PNG data URL (dark ink on transparent). */
    private function signature(int $seed): string
    {
        mt_srand($seed);
        $w = 360; $h = 120;
        $img = imagecreatetruecolor($w, $h);
        imagesavealpha($img, true);
        imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
        imagesetthickness($img, 3);
        $ink = imagecolorallocate($img, 24, 24, 40);

        $x = 20; $y = 70; $phase = mt_rand(0, 100) / 10;
        for ($i = 0; $i < 300; $i++) {
            $nx = 20 + $i * 1.05;
            $ny = 64 + sin($i / 9 + $phase) * 22 * (1 - $i / 400) + cos($i / 4) * 7;
            imageline($img, (int) $x, (int) $y, (int) $nx, (int) $ny, $ink);
            [$x, $y] = [$nx, $ny];
        }
        imageline($img, 40, 98, 300, 90, $ink);

        ob_start();
        imagepng($img);

        return 'data:image/png;base64,'.base64_encode(ob_get_clean());
    }
}
