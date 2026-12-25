<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('vendor'); // admin, vendor
        });

        // Links in invite emails. Kept apart from password resets because they stay valid longer.
        Schema::create('invite_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Sales that came from a tracked link, and the commission the vendor owes us.
        Schema::create('sales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vendor_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('click_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_ref', 120);
            $table->decimal('amount', 10, 2);
            $table->decimal('commission_rate', 5, 2);         // the rate at the time of the sale
            $table->decimal('commission', 10, 2);
            $table->string('status', 20)->default('pending'); // pending, approved, paid, rejected
            $table->string('source', 20)->default('vendor');  // vendor (typed in), postback (automatic)
            $table->timestamps();

            $table->unique(['vendor_id', 'order_ref']);
            $table->index(['status', 'created_at']);
        });

        // Services shown on the website, managed in the admin area.
        Schema::create('services', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 80)->unique();
            $table->string('title', 80);
            $table->string('summary', 400);
            $table->json('points');
            $table->string('icon', 20)->default('web');
            $table->string('price_label', 60)->nullable();
            $table->string('cta_label', 40)->nullable();
            $table->string('cta_url', 300)->nullable();
            $table->unsignedInteger('sort')->default(100);    // lower numbers show first
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        foreach (require database_path('content/services.php') as $index => $service) {
            DB::table('services')->insert([
                ...$service,
                'id' => (string) Str::uuid7(),
                'points' => json_encode($service['points']),
                'sort' => ($index + 1) * 10,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('invite_tokens');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};
