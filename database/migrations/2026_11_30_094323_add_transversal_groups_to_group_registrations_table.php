
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE group_registrations
            MODIFY group_type ENUM(
                'human_capital',
                'gender_inclusion',
                'health_social_protection',
                'mobility_migration',
                'governance_democracy',
                'ai_technology',
                'climate_sustainability',
                'territories_implementation'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        // تحويل القيم الجديدة إلى VARCHAR مؤقتاً
        DB::statement("
            ALTER TABLE group_registrations
            MODIFY group_type VARCHAR(50) NOT NULL
        ");

        // حذف التسجيلات التابعة للمجموعات الثلاث الجديدة
        // غير مستحسن إذا كانت تحتوي على بيانات مهمة.
        DB::statement("
            UPDATE group_registrations
            SET group_type = 'human_capital'
            WHERE group_type IN (
                'ai_technology',
                'climate_sustainability',
                'territories_implementation'
            )
        ");

        // الرجوع إلى ENUM الذي يحتوي على 5 مجموعات
        DB::statement("
            ALTER TABLE group_registrations
            MODIFY group_type ENUM(
                'human_capital',
                'gender_inclusion',
                'health_social_protection',
                'mobility_migration',
                'governance_democracy'
            ) NOT NULL
        ");
    }
};
