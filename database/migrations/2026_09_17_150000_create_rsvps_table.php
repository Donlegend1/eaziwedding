<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('attendance');
            $table->unsignedTinyInteger('guests')->default(1);
            $table->text('message')->nullable();
            $table->timestamps();

            $table->unique(['wedding_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
