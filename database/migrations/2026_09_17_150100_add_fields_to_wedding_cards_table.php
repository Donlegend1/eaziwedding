<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_cards', function (Blueprint $table) {
            $table->foreignId('wedding_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('theme')->default('signature')->after('wedding_id');
            $table->text('invitation_text')->nullable()->after('theme');
            $table->unique('wedding_id');
        });
    }

    public function down(): void
    {
        Schema::table('wedding_cards', function (Blueprint $table) {
            $table->dropUnique(['wedding_id']);
            $table->dropConstrainedForeignId('wedding_id');
            $table->dropColumn(['theme', 'invitation_text']);
        });
    }
};
