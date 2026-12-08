<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** The coordinator role was removed: supervisors now run semesters and import students. */
    public function up(): void
    {
        DB::table('users')->where('role', 'coordinator')->update(['role' => 'supervisor']);
    }

    public function down(): void
    {
        // Nothing to undo: which supervisors used to be coordinators is not recorded.
    }
};
