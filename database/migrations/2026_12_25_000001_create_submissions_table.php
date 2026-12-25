<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contact messages, help desk tickets and remote support bookings all land here.
        Schema::create('submissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('ref', 40)->unique();
            $table->string('type', 20);                     // contact, ticket, booking
            $table->string('status', 20)->default('new');   // new, approved, in_progress, waiting, resolved, closed, cancelled
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('subject')->nullable();
            $table->string('category')->nullable();
            $table->string('priority', 20)->nullable();     // Low, Normal, High, Urgent
            $table->text('message')->nullable();
            $table->string('plan_id', 40)->nullable();      // bookings: which support plan
            $table->decimal('amount', 10, 2)->nullable();   // bookings: price at the time of booking
            $table->string('payment_status', 20)->default('unpaid'); // unpaid, paid, refunded
            $table->json('meta')->nullable();               // history, system details, preferred time
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
