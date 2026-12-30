<?php

namespace Database\Seeders;

use App\Models\Stat;
use Illuminate\Database\Seeder;

/**
 * Impact numbers shown on the home page, in English and Arabic.
 * Every figure matches the CV. Older numbers are switched off (not deleted),
 * so they can be turned back on from the admin panel.
 */
class StatsSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['label' => 'Feasibility & market studies delivered',          'label_ar' => 'دراسة جدوى وأبحاث سوق تم تسليمها',                       'value' => '347', 'suffix' => ''],
            ['label' => 'Reports & Power BI dashboards built',             'label_ar' => 'تقريرًا ولوحة Power BI تم بناؤها',                        'value' => '27',  'suffix' => ''],
            ['label' => 'Average ROI on exhibitions (direct sales)',       'label_ar' => 'متوسط العائد على الاستثمار في المعارض (مبيعات مباشرة)',  'value' => '412', 'suffix' => '%'],
            ['label' => 'Average sales growth for the brands I worked with, over 5 years', 'label_ar' => 'متوسط نمو مبيعات البراندات التي عملت معها، على مدى 5 سنوات', 'value' => '26.4', 'suffix' => '%'],
            ['label' => 'Markets covered: KSA, Qatar, UAE, Yemen, Egypt',  'label_ar' => 'أسواق: السعودية، قطر، الإمارات، اليمن، مصر',             'value' => '5',   'suffix' => ''],
            ['label' => 'Studies delivered on time',                       'label_ar' => 'من الدراسات سُلّمت في موعدها',                            'value' => '100', 'suffix' => '%'],
        ];

        $keep = [];
        foreach ($stats as $i => $row) {
            $stat = Stat::updateOrCreate(
                ['label' => $row['label']],
                array_merge($row, ['order' => $i + 1, 'active' => true])
            );
            $keep[] = $stat->id;
        }

        Stat::whereNotIn('id', $keep)->update(['active' => false]);
    }
}
