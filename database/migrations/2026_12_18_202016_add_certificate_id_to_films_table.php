<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('films', function (Blueprint $table) {
        $table->unsignedBigInteger('certificate_id');
        $table->foreign('certificate_id')->references('id')->on('certificates');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('films', function (Blueprint $table) {
        $table->dropForeign('certificate_id');
        $table->dropColumn('certificate_id');
    });
    }
};
