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
        Schema::table('properties', function (Blueprint $table) {
            // eski district ustunini o‘chirish, agar mavjud bo‘lsa
            if (Schema::hasColumn('properties', 'district')) {
                $table->dropColumn('district');
            }

            // yangi district_id qo‘shish
            $table->unsignedBigInteger('district_id')->nullable()->after('price');

            // foreign key bog‘lash
            $table->foreign('district_id')->references('id')->on('districts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // district_id ustunini o‘chirish
            $table->dropForeign(['district_id']);
            $table->dropColumn('district_id');

            // eski district ustunini qaytarish
            $table->string('district')->nullable();
        });
    }
};
