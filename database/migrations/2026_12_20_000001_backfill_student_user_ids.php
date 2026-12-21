<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->select(['id', 'email'])
            ->orderBy('id')
            ->each(function (object $user): void {
                DB::table('students')
                    ->where('email', $user->email)
                    ->whereNull('user_id')
                    ->update(['user_id' => $user->id]);
            });
    }

    public function down(): void
    {
        // Student user links are restored by the ownership migration and
        // cannot be safely removed during a rollback.
    }
};
