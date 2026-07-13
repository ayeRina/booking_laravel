<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('password');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'check_out')) {
                $table->date('check_out')->nullable()->after('booking_date');
            }
            if (!Schema::hasColumn('bookings', 'guests')) {
                $table->unsignedInteger('guests')->nullable()->after('check_out');
            }
            if (!Schema::hasColumn('bookings', 'phone')) {
                $table->string('phone')->nullable()->after('guests');
            }
            if (!Schema::hasColumn('bookings', 'notes')) {
                $table->text('notes')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('bookings', 'admin_note')) {
                $table->text('admin_note')->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['check_out', 'guests', 'phone', 'notes', 'admin_note']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
