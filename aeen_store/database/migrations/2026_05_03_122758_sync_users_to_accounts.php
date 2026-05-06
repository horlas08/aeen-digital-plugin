<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Truncate accounts table to fix ID/Email mismatches
        \DB::table('accounts')->delete();
        
        // Get all users
        $users = \DB::table('users')->get();
        
        foreach ($users as $user) {
            \DB::table('accounts')->insert([
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->email,
                'email' => $user->email,
                'password' => $user->password,
                'is_active' => 1,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            //
        });
    }
};
