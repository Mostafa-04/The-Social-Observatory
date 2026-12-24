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
    $new = [
        'expertise_other' => 'string',
        'sectors_other' => 'string',
        'working_language_other' => 'string',
        'preferred_language_other' => 'string',
        'no_conflict_of_interest' => 'boolean',
        'has_disability' => 'boolean',
    ];

    foreach ($new as $column => $type) {
        if (! Schema::hasColumn('governance_members', $column)) {
            Schema::table('governance_members', function (Blueprint $table) use ($column, $type) {
                $type === 'boolean'
                    ? $table->boolean($column)->default(false)
                    : $table->string($column)->nullable();
            });
        }
    }

    Schema::table('governance_members', function (Blueprint $table) {
        $table->text('biography_long')->nullable()->change();
        $table->text('biography_en')->nullable()->change();
        $table->text('publications_url')->nullable()->change();
        $table->string('availability')->nullable()->change();
        $table->text('conflict_of_interest')->nullable()->change();
        $table->string('invited_by')->nullable()->change();
        $table->json('working_languages')->nullable()->change();
        $table->string('preferred_language')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('governance_members', function (Blueprint $table) {
            $table->dropColumn([
                'expertise_other',
                'sectors_other',
                'working_language_other',
                'preferred_language_other',
                'no_conflict_of_interest',
                'has_disability',
                'working_languages',
                'preferred_language',
            ]);
        });
    }
};
