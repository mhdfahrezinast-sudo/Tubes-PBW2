<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_rentals', function (Blueprint $table) {
            $table->id();

            $table->string('order_code')->unique();

            // ID pengguna berasal dari database Frontend.
            $table->unsignedBigInteger('user_id');

            // Kendaraan yang disewa.
            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->restrictOnDelete();

            // Terhubung ke booking tiket jika ada.
            $table->foreignId('ticket_booking_id')
                ->nullable()
                ->constrained('bookings')
                ->nullOnDelete();

            $table->date('start_date');
            $table->date('end_date');

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('total_price', 12, 2);

            $table->enum('payment_status', [
                'pending',
                'paid',
                'failed',
                'expired',
                'cancelled',
            ])->default('pending');

            $table->string('snap_token')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_rentals');
    }
};
