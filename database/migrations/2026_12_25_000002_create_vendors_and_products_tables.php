<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Partner companies. An application starts as "pending" until an admin approves it.
        Schema::create('vendors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete(); // their login, once approved
            $table->string('company');
            $table->string('contact_name');
            $table->string('email')->unique();
            $table->string('phone', 60)->nullable();
            $table->string('website', 500)->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->decimal('commission_rate', 5, 2)->default(10); // percent
            $table->string('status', 20)->default('pending');      // pending, approved, rejected, suspended
            $table->string('api_key', 64)->unique();               // for reporting sales automatically
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        // A product without a vendor is Accunet's own.
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vendor_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('code', 20)->unique();                  // used in the tracked link /go/<code>
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->char('currency', 3)->default('USD');
            $table->text('destination_url');                       // the vendor's product page
            $table->string('image_url', 500)->nullable();
            $table->string('image_public_id')->nullable();
            $table->json('gallery')->nullable();                   // up to 2 more images
            $table->json('options')->nullable();                   // choices such as colour and size
            $table->decimal('commission_rate', 5, 2)->nullable();  // replaces the vendor's rate when set
            $table->string('status', 20)->default('pending');      // draft, pending, active, rejected, archived
            $table->boolean('featured')->default(false);
            $table->timestamps();

            $table->index(['status', 'featured', 'created_at']);
        });

        // One row per click on a tracked link. Its id goes to the vendor as click_id.
        Schema::create('clicks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('vendor_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('referrer', 500)->nullable();
            $table->string('user_agent', 300)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['vendor_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clicks');
        Schema::dropIfExists('products');
        Schema::dropIfExists('vendors');
    }
};
