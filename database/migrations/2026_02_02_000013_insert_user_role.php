<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Insert 'user' role if not exists
        if (Schema::hasTable('roles')) {
            \DB::table('roles')->updateOrInsert(
                ['name' => 'user'],
                ['label' => 'User', 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('roles')) {
            \DB::table('roles')->where('name', 'user')->delete();
        }
    }
};
