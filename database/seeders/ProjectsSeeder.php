<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Case studies shown in the home page "Command Center".
 * Edit them later from the admin panel (Content → Command Center).
 */
class ProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Enterprise BI Reports',
                'category' => 'Business Intelligence',
                'scope' => 'Designed and deployed a centralized ecosystem of executive Power BI dashboards, eliminating data silos and equipping leadership with real-time visibility into mission-critical KPIs.',
                'role' => 'Dashboard design, DAX modeling, KPI tracking, and automated reporting.',
                'methods' => 'Power BI · DAX · Data Modelling · Storytelling',
                'output' => 'Automated leadership dashboards and monthly performance ecosystem.',
                'title_ar' => 'منظومة تقارير ذكاء الأعمال',
                'category_ar' => 'ذكاء الأعمال',
                'scope_ar' => 'تصميم ونشر منظومة لوحات معلومات تنفيذية على Power BI، تزيل عزل البيانات وتمنح القيادة رؤية لحظية لمؤشرات الأداء الحرجة.',
                'role_ar' => 'تصميم اللوحات، نمذجة DAX، تتبع مؤشرات الأداء، والتقارير المؤتمتة.',
                'methods_ar' => 'Power BI · DAX · نمذجة البيانات · السرد البصري',
                'output_ar' => 'لوحات معلومات تنفيذية مؤتمتة ومنظومة أداء شهرية.',
                'visual' => 'case-bi',
                'icon' => 'chart',
            ],
            [
                'title' => 'Market Research Insights',
                'category' => 'Market Intelligence',
                'scope' => 'Authored comprehensive market research reports covering market sizing, demand assessment, competitive mapping, and consumer insights across key expansion markets.',
                'role' => 'Research design, competitor review, qualitative & quantitative synthesis.',
                'methods' => 'Market Sizing · Consumer Insights · Competitive Review',
                'output' => 'Board-approved executive strategy reports and intelligence briefs.',
                'title_ar' => 'تقارير أبحاث السوق',
                'category_ar' => 'استخبارات السوق',
                'scope_ar' => 'إعداد تقارير بحثية شاملة تغطي حجم السوق، وتقييم الطلب، والخريطة التنافسية، ورؤى المستهلك عبر أسواق التوسع الرئيسية.',
                'role_ar' => 'تصميم البحث، مراجعة المنافسين، والتحليل الكمي والنوعي.',
                'methods_ar' => 'تحليل حجم السوق · رؤى المستهلك · المراجعة التنافسية',
                'output_ar' => 'تقارير استراتيجية معتمدة من مجلس الإدارة وإحاطات استخباراتية.',
                'visual' => 'case-consumer',
                'icon' => 'search',
            ],
            [
                'title' => 'Feasibility Studies',
                'category' => 'Strategy / Feasibility',
                'scope' => 'Built dynamic spatial and commercial feasibility models for expansion opportunities, analyzing catchment demographics and commercial viability to de-risk investment.',
                'role' => 'Desk research, market scanning, feasibility logic structuring.',
                'methods' => 'Location Analysis · Financial Projections · Competitive Benchmarking',
                'output' => 'Investment decision briefs and site selection frameworks.',
                'title_ar' => 'دراسات الجدوى',
                'category_ar' => 'الاستراتيجية / الجدوى',
                'scope_ar' => 'بناء نماذج جدوى مكانية وتجارية ديناميكية لفرص التوسع، تحلل ديموغرافيا المنطقة المستهدفة والجدوى التجارية لتقليل مخاطر الاستثمار.',
                'role_ar' => 'البحث المكتبي، مسح السوق، وهيكلة منطق الجدوى.',
                'methods_ar' => 'تحليل الموقع · التوقعات المالية · المقارنة المرجعية التنافسية',
                'output_ar' => 'ملخصات قرار الاستثمار وأطر اختيار المواقع.',
                'visual' => 'case-feasibility',
                'icon' => 'document',
            ],
            [
                'title' => 'Commercial Budgets',
                'category' => 'Finance / Strategy',
                'scope' => 'Structured high-fidelity financial and commercial planning models enabling rigorous budget allocation, dynamic scenario analysis, and ROI tracking.',
                'role' => 'Budget logic design, scenario planning, reporting structure.',
                'methods' => 'Financial Modelling · Scenario Analysis · Resource Allocation',
                'output' => 'Dynamic budget frameworks and executive financial views.',
                'title_ar' => 'الميزانيات التجارية',
                'category_ar' => 'المالية / الاستراتيجية',
                'scope_ar' => 'هيكلة نماذج تخطيط مالي وتجاري عالية الدقة تتيح توزيعاً محكماً للميزانية، وتحليل سيناريوهات ديناميكي، وتتبع العائد على الاستثمار.',
                'role_ar' => 'تصميم منطق الميزانية، تخطيط السيناريوهات، وهيكلة التقارير.',
                'methods_ar' => 'النمذجة المالية · تحليل السيناريوهات · تخصيص الموارد',
                'output_ar' => 'أطر ميزانية ديناميكية وعروض مالية تنفيذية.',
                'visual' => 'case-budget',
                'icon' => 'document',
            ],
            [
                'title' => 'Marketing Action Plans',
                'category' => 'Strategy / Go-To-Market',
                'scope' => 'Developed the foundational commercial logic and annual marketing action plans, defining precise geographic market entry strategies and tactical execution roadmaps.',
                'role' => 'Strategy formulation, segmentation, tactical planning, execution roadmap.',
                'methods' => 'Market Entry · Channel Strategy · Tactical Planning',
                'output' => 'Comprehensive marketing action plans and go-to-market strategies.',
                'title_ar' => 'خطط العمل التسويقية',
                'category_ar' => 'الاستراتيجية / دخول الأسواق',
                'scope_ar' => 'تطوير المنطق التجاري الأساسي وخطط العمل التسويقية السنوية، مع تحديد استراتيجيات دخول السوق الجغرافية وخرائط التنفيذ التكتيكية.',
                'role_ar' => 'صياغة الاستراتيجية، التقسيم، التخطيط التكتيكي، وخريطة التنفيذ.',
                'methods_ar' => 'دخول الأسواق · استراتيجية القنوات · التخطيط التكتيكي',
                'output_ar' => 'خطط عمل تسويقية شاملة واستراتيجيات دخول السوق.',
                'visual' => 'case-gtm',
                'icon' => 'document',
            ],
        ];

        foreach ($projects as $i => $row) {
            Project::updateOrCreate(
                ['title' => $row['title']],
                array_merge($row, ['order' => $i + 1, 'active' => true])
            );
        }

        // Earlier highlights from the first version of the site: kept in the database, hidden from the
        // Command Center. Re-enable any of them from the admin panel.
        Project::whereIn('title', ['ECH BI Ecosystem', 'Exhibitions Scale-Up Program', '3-Brand Launch'])
            ->update(['active' => false]);
    }
}
