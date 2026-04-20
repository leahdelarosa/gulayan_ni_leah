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
        Schema::table('users', function (Blueprint $table) {
            // Rename 'name' to 'first_name'
            $table->renameColumn('name', 'first_name');
            
            // Add new columns
            $table->string('last_name')->after('first_name');
            $table->enum('role', ['farmer', 'developer'])->default('developer')->after('last_name');
            
            // Remove columns that are not in the required schema
            $table->dropColumn(['email_verified_at', 'remember_token']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Restore the original columns
            $table->renameColumn('first_name', 'name');
            $table->dropColumn(['last_name', 'role']);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });
    }
};
