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

            $table->string('white_venue')->nullable();
            $table->string('trad_venue')->nullable();
            $table->string('venue_lat')->nullable();
            $table->string('trad_date')->nullable();
            $table->string('venue_lng')->nullable();
            $table->string('trad_lat')->nullable();
            $table->string('trad_lng')->nullable();
            $table->string('groom_family')->nullable();
            $table->string('bride_family')->nullable();

            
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
