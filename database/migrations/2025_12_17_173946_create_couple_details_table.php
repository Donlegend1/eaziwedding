<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('couple_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wedding_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->text('bride_bio')->nullable();
            $table->string('bride_image')->nullable();
            $table->text('groom_bio')->nullable();
            $table->string('groom_image')->nullable();
            $table->json('love_story')->nullable();
            $table->string('hashtag')->unique()->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couple_details');
    }
};
