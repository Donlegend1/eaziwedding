<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weddings', function (Blueprint $table) {
            if (!Schema::hasColumn('weddings', 'whatsapp_phone')) {
                $table->string('whatsapp_phone', 20)->nullable()->after('invitation_message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('weddings', function (Blueprint $table) {
            if (Schema::hasColumn('weddings', 'whatsapp_phone')) {
                $table->dropColumn('whatsapp_phone');
            }
        });
    }
};
