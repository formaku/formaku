<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formaku_offers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('record_id')->constrained('formaku_records');
            $table->string('number', 64)->nullable()->unique();
            $table->unsignedInteger('version')->default(1);
            $table->json('draft');
            $table->text('internal_note')->nullable();
            $table->unsignedBigInteger('author_id')->nullable();
            // The only sent version the customer may decide on. Null before sending and after a withdrawal.
            $table->unsignedBigInteger('current_version_id')->nullable();
            $table->timestamps();
        });
        Schema::create('formaku_offer_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('offer_id')->constrained('formaku_offers');
            $table->unsignedInteger('number');
            // Text, not JSON: some databases rewrite JSON, and the hash covers the exact stored bytes.
            $table->longText('content');
            $table->char('content_hash', 64);
            $table->unsignedBigInteger('sent_by')->nullable();
            $table->timestamp('sent_at');
            $table->unique(['offer_id', 'number']);
        });
        Schema::create('formaku_offer_decisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('offer_version_id')->unique()->constrained('formaku_offer_versions');
            $table->string('decision', 16);
            $table->text('reason')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamp('decided_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formaku_offer_decisions');
        Schema::dropIfExists('formaku_offer_versions');
        Schema::dropIfExists('formaku_offers');
    }
};
