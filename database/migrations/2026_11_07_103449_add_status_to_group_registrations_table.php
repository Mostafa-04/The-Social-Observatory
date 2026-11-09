
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('group_registrations', function (Blueprint $table) {
            $table->string('status', 20)
                ->default('active')
                ->index();

            $table->timestamp('declined_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('group_registrations', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'declined_at']);
        });
    }
};
