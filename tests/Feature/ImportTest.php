<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ImportTest extends TestCase
{
    use RefreshDatabase;

    private User $supervisor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->supervisor = User::factory()->supervisor()->create(['username' => 'dr.aisyah']);
    }

    private function upload(string $csv)
    {
        return $this->actingAs($this->supervisor)->post('/students/import', [
            'file' => UploadedFile::fake()->createWithContent('students.csv', $csv),
        ]);
    }

    public function test_students_are_imported_and_assigned_to_the_supervisor(): void
    {
        $this->upload("username,name,email,password\na192920,Siti Aminah,siti@siswa.ukm.edu.my,secret123\nA192921,Ali Bakar,,\n")
            ->assertOk()->assertSee('2 of 2 rows imported');

        $siti = User::where('username', 'A192920')->firstOrFail();
        $this->assertSame('dr.aisyah', $siti->supervisor->username);
        $this->assertTrue($siti->isStudent());
        $this->assertTrue(Hash::check('secret123', $siti->password));
        $this->assertSame($this->supervisor->id, User::where('username', 'A192921')->value('supervisor_id'));
    }

    public function test_bad_rows_are_skipped_with_a_reason_and_good_rows_still_import(): void
    {
        $this->upload("username,name\nA1,Good Student\nA2,\nA1,Twice\n")
            ->assertOk()
            ->assertSee('1 of 3 rows imported')
            ->assertSee('Line 3')
            ->assertSee('Line 4');

        $this->assertSame(1, User::where('role', 'student')->count());
    }

    public function test_malay_headers_from_excel_are_understood(): void
    {
        $this->upload("\xEF\xBB\xBFNo Matrik,Nama,Emel\nA300001,Nur Aisyah,\n")->assertOk();

        $this->assertSame('Nur Aisyah', User::where('username', 'A300001')->value('name'));
    }

    public function test_the_template_downloads_and_students_cannot_import(): void
    {
        $this->actingAs($this->supervisor)->get('/students/import/template.csv')->assertOk();
        $this->actingAs($this->supervisor)->get('/students/import')->assertOk();

        $this->actingAs(User::factory()->create())->get('/students/import')->assertForbidden();
    }
}