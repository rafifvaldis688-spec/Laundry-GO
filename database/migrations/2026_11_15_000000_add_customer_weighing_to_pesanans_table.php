<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->foreignId('layanan_id')->nullable()->after('kasir_id')
                ->constrained('layanans')->restrictOnDelete();
            $table->decimal('berat', 8, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('layanan_id');
        });
    }
};
