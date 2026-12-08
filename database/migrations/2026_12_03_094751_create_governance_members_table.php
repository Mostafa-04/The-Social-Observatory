
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('governance_members', function (Blueprint $table) {
            $table->id();

            $table->string('full_name');
            $table->string('email')->unique();

            $table->string('professional_title');
            $table->json('expertise');
            $table->text('biography');

            $table->string('photo');

            $table->string('preferred_language', 10)
                ->default('fr');

                $table->string('preferred_language_other')->nullable();
            $table->string('slug')->unique();

            $table->boolean('publication_consent')
                ->default(false);

                 

        $table->string('expertise_other')->nullable();



            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('governance_members');
    }
};
