<?php

use App\Models\Article;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Texts and prices of the website, managed in the admin area. They start with database/content. */
return new class extends Migration
{
    public function up(): void
    {
        // Company details and payment terms.
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 40)->primary();
            $table->json('value');
        });

        // Remote support prices.
        Schema::create('plans', function (Blueprint $table) {
            $table->string('id', 20)->primary();              // used in links: /book?plan=care
            $table->string('name', 60);
            $table->decimal('amount', 10, 2);
            $table->string('unit', 40);                       // per session, per month
            $table->string('description', 200);
            $table->json('features');
            $table->string('cta', 40);
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('sort')->default(100);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('topic', 30)->index();
            $table->string('question', 200);
            $table->text('answer');
            $table->boolean('home')->default(false);          // also shown on the home page
            $table->unsignedInteger('sort')->default(100);    // lower numbers show first
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Tips and guides on the Insights page.
        Schema::create('articles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 80)->unique();
            $table->string('title', 120);
            $table->string('excerpt', 300);
            $table->string('category', 40);
            $table->text('body');
            $table->unsignedSmallInteger('read_mins');
            $table->date('published_on')->index();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        $content = fn (string $name) => require database_path("content/{$name}.php");

        Setting::put($content('settings'));
        foreach ($content('plans') as $i => $plan) {
            (new Plan)->forceFill([...$plan, 'sort' => ($i + 1) * 10])->save();
        }
        foreach ($content('faqs') as $topic => $faqs) {
            foreach ($faqs as $i => $faq) {
                Faq::create([...$faq, 'topic' => $topic, 'sort' => ($i + 1) * 10]);
            }
        }
        foreach ($content('articles') as $article) {
            (new Article)->forceFill($article)->save();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('settings');
    }
};
