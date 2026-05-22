<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('accommodation_id')->constrained()->restrictOnDelete();
            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone');
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->unsignedInteger('number_of_guests');
            $table->enum('status', ['pending', 'approved', 'checked_in', 'checked_out', 'cancelled', 'rejected'])->default('pending');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->text('special_requests')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('checked_out_at')->nullable();
            $table->timestamps();

            $table->index(['accommodation_id', 'check_in_date', 'check_out_date', 'status'], 'booking_availability_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
