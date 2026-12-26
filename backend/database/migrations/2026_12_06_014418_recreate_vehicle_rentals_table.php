    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan token Midtrans ke transaksi utama.
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('snap_token')->nullable();
        });

        // Buat ulang tabel rental sebagai add-on booking.
        Schema::dropIfExists('vehicle_rentals');

        Schema::create('vehicle_rentals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_booking_id')
                ->unique()
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->restrictOnDelete();

            $table->date('start_date');
            $table->date('end_date');

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('total_price', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_rentals');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('snap_token');
        });
    }
};
