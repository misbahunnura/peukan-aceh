<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stalls', function (Blueprint $table) {
            $table->string('region')->nullable()->after('village'); // daerah asal, mis. Gayo
            $table->text('story')->nullable()->after('description'); // cerita di balik lapak
            $table->string('photo')->nullable()->after('story');     // foto pemilik / lapak
        });

        // Isi daerah otomatis dari kolom kota/gampong yang sudah ada
        foreach (DB::table('stalls')->get(['id', 'village']) as $stall) {
            $village = trim((string) $stall->village);
            if ($village === '') {
                continue;
            }
            $region = stripos($village, 'takengon') !== false ? 'Gayo' : $village;
            DB::table('stalls')->where('id', $stall->id)->update(['region' => $region]);
        }
    }

    public function down(): void
    {
        Schema::table('stalls', function (Blueprint $table) {
            $table->dropColumn(['region', 'story', 'photo']);
        });
    }
};
