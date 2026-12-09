<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Privacy-friendly site analytics: no IP address and no extra cookie is stored.
 * Visitors are a hash of IP + browser + day; visits are a hash of the existing Laravel session.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_page_views', function (Blueprint $table) {
            $table->id();
            $table->char('visitor_hash', 16)->index();
            $table->char('session_hash', 16)->index();
            $table->string('path', 255)->index();
            $table->string('title', 255)->nullable();
            $table->string('page_type', 40)->nullable();
            $table->string('universe', 10)->nullable();
            $table->boolean('is_entry')->default(false);
            $table->string('referrer_host', 120)->nullable();
            $table->string('source', 60)->default('Direct');
            $table->string('source_type', 20)->default('direct');
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 150)->nullable();
            $table->char('country', 2)->nullable();
            $table->string('region', 60)->nullable();
            $table->string('timezone', 60)->nullable();
            $table->string('language', 10)->nullable();
            $table->string('device', 10)->nullable();
            $table->string('browser', 30)->nullable();
            $table->string('os', 30)->nullable();
            $table->timestamp('created_at')->index();
        });

        Schema::create('analytics_form_events', function (Blueprint $table) {
            $table->id();
            $table->char('visitor_hash', 16)->index();
            $table->char('session_hash', 16)->index();
            $table->string('form', 30)->index();
            $table->unsignedTinyInteger('step');
            $table->string('action', 20)->default('view');
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_form_events');
        Schema::dropIfExists('analytics_page_views');
    }
};
