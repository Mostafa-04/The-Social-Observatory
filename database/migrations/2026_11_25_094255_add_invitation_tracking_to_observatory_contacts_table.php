
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('observatory_contacts', function (Blueprint $table) {
            $table->timestamp('invitation_queued_at')->nullable();
            $table->timestamp('invitation_sent_at')->nullable();
            $table->timestamp('invitation_failed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('observatory_contacts', function (Blueprint $table) {
            $table->dropColumn([
                'invitation_queued_at',
                'invitation_sent_at',
                'invitation_failed_at',
            ]);
        });
    }
};
