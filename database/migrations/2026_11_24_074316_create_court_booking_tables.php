
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sport');
            $table->unsignedInteger('hourly_rate');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('court_id')
                ->constrained('courts')
                ->restrictOnDelete();

            $table->string('customer_name');
            $table->string('phone', 20)->nullable();
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('total_price');

            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'blocked'
            ])->default('pending');

            $table->boolean('paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['court_id', 'booking_date', 'status']);
            $table->index('paid_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });

        Schema::dropIfExists('bookings');
        Schema::dropIfExists('courts');
    }
};
