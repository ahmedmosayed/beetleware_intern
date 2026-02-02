<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('email')->constrained('roles')->nullOnDelete();
        });

        // Migrate existing enum values to role_id
        if (Schema::hasTable('users') && Schema::hasTable('roles')) {
            $roles = \DB::table('roles')->pluck('id', 'name');
            \DB::table('users')->get()->each(function ($user) use ($roles) {
                $roleName = $user->role ?? 'student';
                $roleId = $roles[$roleName] ?? null;
                if ($roleId) {
                    \DB::table('users')->where('id', $user->id)->update(['role_id' => $roleId]);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });
    }
};
