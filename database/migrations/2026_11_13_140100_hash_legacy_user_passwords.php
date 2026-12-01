<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->select(['id', 'password'])
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    $passwordInfo = password_get_info($user->password);

                    if (($passwordInfo['algoName'] ?? 'unknown') === 'unknown') {
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update(['password' => Hash::make($user->password)]);
                    }
                }
            });
    }

    public function down(): void
    {
        // Password hashes cannot be safely converted back to the original passwords.
    }
};
