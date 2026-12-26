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

            // ID pengguna dari database Frontend.
            $table->unsignedBigInteger('user_id');

            // Destinasi yang dipesan.
            $table->foreignId('destination_id')
                ->constrained('destinations')
                ->restrictOnDelete();

            $table->string('booking_code')->unique();

            // Informasi kunjungan.
            $table->date('visit_date');
            $table->unsignedInteger('quantity');

            // Harga tiket saat booking dibuat.
            $table->decimal('ticket_price', 12, 2);
            $table->decimal('total_price', 12, 2);

            $table->enum('status', [
                'pending',
                'paid',
                'cancelled',
                'expired',
            ])->default('pending');

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['destination_id', 'visit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
