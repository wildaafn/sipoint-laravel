<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->after('name')->nullable()->unique();
        });

        // Populate username for existing users
        \App\Models\User::all()->each(function ($user) {
            // Generate username from email prefix or name if email is missing
            $username = explode('@', $user->email)[0] ?? Str::slug($user->name);

            // Ensure uniqueness (basic check)
            $count = \App\Models\User::where('username', $username)->count();
            if ($count > 0) {
                $username .= ($count + 1);
            }

            $user->username = $username;
            $user->save();
        });

        // Make it not nullable after population
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};
