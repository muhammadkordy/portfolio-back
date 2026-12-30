<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "Saudi Market Pulse", one row per weekly episode built from SAMA's weekly POS report.
 * Seeds episode 1 (week 29 November – 5 December 2026) with figures from SAMA's report.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('market_pulses')) {
            Schema::create('market_pulses', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('episode_no');
                $table->date('week_start');
                $table->date('week_end');
                $table->decimal('total_value_bn', 8, 2);       // SAR billion
                $table->decimal('prev_value_bn', 8, 2)->nullable();
                $table->decimal('transactions_m', 8, 1);       // million transactions
                $table->decimal('prev_transactions_m', 8, 1)->nullable();
                $table->json('sectors')->nullable();           // [{name_ar,name_en,value_bn,change_pct}]
                $table->json('movers')->nullable();            // [{name_ar,name_en,change_pct}]
                $table->json('cities')->nullable();            // [{name_ar,name_en,value_bn,share_pct}]
                $table->text('script_ar')->nullable();
                $table->text('script_en')->nullable();
                $table->string('source_url', 500)->nullable();
                $table->boolean('published')->default(true);
                $table->timestamps();
            });
        }

        if (DB::table('market_pulses')->count() === 0) {
            DB::table('market_pulses')->insert([
                'episode_no' => 1,
                'week_start' => '2026-11-29',
                'week_end' => '2026-12-05',
                'total_value_bn' => 15.92,
                'prev_value_bn' => 15.65,
                'transactions_m' => 268.9,
                'prev_transactions_m' => 257.6,
                'sectors' => json_encode([
                    ['name_ar' => 'الأغذية والمشروبات', 'name_en' => 'Food & beverages', 'value_bn' => 2.81, 'change_pct' => 10.9],
                    ['name_ar' => 'المطاعم والمقاهي', 'name_en' => 'Restaurants & cafés', 'value_bn' => 1.97, 'change_pct' => -3.9],
                    ['name_ar' => 'الملابس والإكسسوارات', 'name_en' => 'Apparel & accessories', 'value_bn' => 1.48, 'change_pct' => -2.4],
                    ['name_ar' => 'النقل', 'name_en' => 'Transportation', 'value_bn' => 1.12, 'change_pct' => 5.2],
                    ['name_ar' => 'الصحة', 'name_en' => 'Health', 'value_bn' => 0.97, 'change_pct' => 8.8],
                ], JSON_UNESCAPED_UNICODE),
                'movers' => json_encode([
                    ['name_ar' => 'التعليم', 'name_en' => 'Education', 'change_pct' => 168.7],
                    ['name_ar' => 'المجوهرات', 'name_en' => 'Jewelry', 'change_pct' => -33.3],
                    ['name_ar' => 'الفنادق', 'name_en' => 'Hotels', 'change_pct' => -23.2],
                ], JSON_UNESCAPED_UNICODE),
                'cities' => json_encode([
                    ['name_ar' => 'الرياض', 'name_en' => 'Riyadh', 'value_bn' => 5.61, 'share_pct' => 35.2],
                    ['name_ar' => 'جدة', 'name_en' => 'Jeddah', 'value_bn' => 2.04, 'share_pct' => 12.8],
                ], JSON_UNESCAPED_UNICODE),
                'script_ar' => <<<'TXT'
هلا والله، معكم «نبض السوق السعودي»، وحلقة هالأسبوع من 29 نوفمبر لين 5 ديسمبر 2026.

نبدأ بالرقم الكبير: الصرف عبر نقاط البيع وصل تقريبًا 15.9 مليار ريال، يعني زيادة 1.7% عن الأسبوع اللي قبله. والعمليات زادت أسرع من القيمة: 268.9 مليون عملية، بزيادة 4.4%. وش معنى هالكلام؟ الناس تشتري أكثر، بس متوسط الفاتورة صار أصغر شوي، تقريبًا 59 ريال للعملية.

وانتبهوا إن هالأسبوع جا بعد صرف الرواتب يوم 27، وهذي عادة من الأسابيع اللي يرتفع فيها الصرف.

وين راحت الفلوس؟ الأغذية والمشروبات في المقدمة بـ 2.8 مليار ريال، وطالعة 10.9%. بعدها المطاعم والمقاهي بحوالي 2 مليار، بس نازلة 3.9%. والملابس 1.5 مليار ونازلة شوي.

أكبر الحركات في الأسبوع: التعليم قفز 168.7%، والمجوهرات نزلت 33.3%، والفنادق نزلت 23.2%.

وعلى مستوى المدن، الرياض لحالها أخذت 35% من الصرف، بحوالي 5.6 مليار ريال، وبعدها جدة بحوالي 2 مليار.

الخلاصة لصاحب المشروع: إذا نشاطك أكل أو تجزئة يومية، الطلب ماشي زين بعد الرواتب، بس متوسط الفاتورة أصغر، فركّز على عدد الزيارات. وإذا عندك مطعم أو فندق، هالأسبوع كان أهدى، فخطط عروضك على أسابيع الرواتب.

المصدر: البنك المركزي السعودي، تقرير نقاط البيع الأسبوعي. نشوفكم الأسبوع الجاي.
TXT,
                'script_en' => <<<'TXT'
Welcome to Saudi Market Pulse, covering 29 November to 5 December 2026.

Point-of-sale spending reached about SAR 15.9 billion, up 1.7% on the previous week. Transactions grew faster, up 4.4% to 268.9 million, so people bought more often but the average ticket was smaller, at about SAR 59.

The week followed the salary payment on the 27th, which is usually when spending rises.

Food and beverages led with SAR 2.8 billion, up 10.9%. Restaurants and cafés followed with about SAR 2 billion, down 3.9%, and apparel reached SAR 1.5 billion, slightly down.

The biggest moves: education up 168.7%, jewelry down 33.3% and hotels down 23.2%.

Riyadh alone took 35% of spending, about SAR 5.6 billion, followed by Jeddah with about SAR 2 billion.

The takeaway: grocery and everyday retail demand is steady after payday, but baskets are smaller, so focus on visit frequency. Restaurants and hotels had a quieter week, so plan offers around salary weeks.

Source: Saudi Central Bank (SAMA), weekly point-of-sale report.
TXT,
                'source_url' => 'https://www.sama.gov.sa/ar-sa/Statistics/Indices/POS/Weekly_Points_of_Sale_Transactions_Report_5th-Dec-2026.pdf',
                'published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('market_pulses');
    }
};
