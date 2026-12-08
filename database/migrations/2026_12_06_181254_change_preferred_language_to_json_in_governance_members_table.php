<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('governance_members', function (Blueprint $table) {
            $table->json('preferred_languages')->nullable()->after('photo');
        });

        // نقل البيانات القديمة (لغة واحدة) إلى المصفوفة الجديدة
        DB::table('governance_members')->orderBy('id')->each(function ($row) {
            DB::table('governance_members')
                ->where('id', $row->id)
                ->update(['preferred_languages' => json_encode([$row->preferred_language])]);
        });

        Schema::table('governance_members', function (Blueprint $table) {
            $table->dropColumn('preferred_language');
        });
    }

    public function down(): void
    {
        Schema::table('governance_members', function (Blueprint $table) {
            $table->string('preferred_language', 10)->default('fr')->after('photo');
        });

        DB::table('governance_members')->orderBy('id')->each(function ($row) {
            $langs = json_decode($row->preferred_languages ?? '[]', true);
            DB::table('governance_members')
                ->where('id', $row->id)
                ->update(['preferred_language' => $langs[0] ?? 'fr']);
        });

        Schema::table('governance_members', function (Blueprint $table) {
            $table->dropColumn('preferred_languages');
        });
    }
};