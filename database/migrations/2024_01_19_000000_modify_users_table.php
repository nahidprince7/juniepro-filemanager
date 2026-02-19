<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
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
            // Rename 'name' to 'first_name' and add 'last_name'
            $table->renameColumn('name', 'first_name');
            $table->string('last_name')->after('first_name');

            // Add additional fields
            $table->string('company')->after('last_name')->nullable();
            $table->string('phone_number')->after('company')->nullable();

            // Add role and status fields
            $table->string('role')->default(UserRole::USER->value)->after('remember_token');
            $table->string('status')->default(UserStatus::PENDING->value)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert changes
            $table->renameColumn('first_name', 'name');
            $table->dropColumn([
                'last_name',
                'company',
                'phone_number',
                'role',
                'status'
            ]);
        });
    }
};
