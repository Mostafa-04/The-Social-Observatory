
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('governance_members', function (Blueprint $table) {

            // 1. Instance visée
            $table->string('governance_instance')->nullable();
            $table->string('thematic_committee')->nullable();

            // 2. Identité
            $table->string('phone', 30)->nullable();
            $table->string('country')->nullable();
            $table->string('african_region')->nullable();

            // 3. Profil professionnel
            $table->string('organization')->nullable();
            $table->string('current_position')->nullable();
            $table->boolean('personal_capacity')->default(false);

            // 4. Expertise : thématiques
            // Le champ expertise existe déjà dans l'ancienne table.

            // 5. Expertise : compétences
            $table->json('skills')->nullable();
            $table->string('skills_other')->nullable();

            // 6. Secteur d'exercice
            $table->json('sectors')->nullable();

            // 7. Biographie et liens
            $table->text('biography_fr')->nullable();
            $table->text('biography_en')->nullable();
            $table->text('biography_long')->nullable();
            $table->string('linkedin_url', 2048)->nullable();
            $table->string('publications_url', 2048)->nullable();

            // 8. Photo
            // Le champ photo existe déjà.

            // 9. Langues et disponibilité
            $table->json('working_languages')->nullable();
            $table->string('preferred_language')->nullable();
            $table->string('availability')->nullable();

            // 10. Engagement et accessibilité
            $table->boolean('charter_accepted')->default(false);
            $table->text('conflict_of_interest')->nullable();
            $table->text('accessibility_needs')->nullable();
            $table->string('invited_by')->nullable();

            // 11. Consentements
            $table->boolean('data_processing_consent')->default(false);
            // publication_consent existe déjà.
            $table->boolean('communications_consent')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('governance_members', function (Blueprint $table) {
            $table->dropColumn([
                'governance_instance',
                'thematic_committee',
                'phone',
                'country',
                'african_region',
                'organization',
                'current_position',
                'personal_capacity',
                'skills',
                'skills_other',
                'sectors',
                'biography_fr',
                'biography_en',
                'biography_long',
                'linkedin_url',
                'publications_url',
                'working_languages',
                'preferred_language',
                'availability',
                'charter_accepted',
                'conflict_of_interest',
                'accessibility_needs',
                'invited_by',
                'data_processing_consent',
                'communications_consent',
            ]);
        });
    }
};
