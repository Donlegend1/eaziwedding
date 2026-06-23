<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('weddings', function (Blueprint $table) {
            if (!Schema::hasColumn('weddings', 'white_venue')) {
                $table->string('white_venue')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'trad_venue')) {
                $table->string('trad_venue')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'venue_lat')) {
                $table->string('venue_lat')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'trad_date')) {
                $table->string('trad_date')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'venue_lng')) {
                $table->string('venue_lng')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'trad_lat')) {
                $table->string('trad_lat')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'trad_lng')) {
                $table->string('trad_lng')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'groom_family')) {
                $table->string('groom_family')->nullable();
            }
            if (!Schema::hasColumn('weddings', 'bride_family')) {
                $table->string('bride_family')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('weddings', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn([
                'trad_venue',
                'venue_lat',
                'venue_lng',
                'trad_lat',
                'trad_lng',
                'bride_family',
                'groom_family'

            ]);
        });
    }
};
