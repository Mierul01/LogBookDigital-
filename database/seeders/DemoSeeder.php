<?php

namespace Database\Seeders;

use App\Models\Logbook;
use App\Models\LogbookEvent;
use App\Models\Semester;
use App\Models\User;
use App\Notifications\LogbookActivity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;

/**
 * Sample data for the live demo (DEMO_MODE) and the static export.
 * Run: php artisan migrate:fresh --seed --seeder=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    /** Sample data for the live demo: four students, signed entries with history, notifications. */
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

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
