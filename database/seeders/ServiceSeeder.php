<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title_fr' => 'Portes U-PVC & Aluminium',
                'title_ar' => 'الأبواب U-PVC و الألمنيوم',
                'description_fr' => 'Portes modernes avec excellente isolation phonique et thermique. Disponibles en couleurs: SONOMA BEIGE, NOYER RAHLI, NOYER FLAMME, CHÊNE, OZIGO. Design européen, haute durabilité et entretien facile.',
                'description_ar' => 'أبواب عصرية بعزل صوتي وحراري ممتاز. متوفرة بألوان: SONOMA BEIGE, NOYER RAHLI, NOYER FLAMME, CHÊNE, OZIGO. تصميم أوروبي، متانة عالية، وصيانة ساهلة.',
                'icon' => '🚪',
                'image' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?w=800&q=80',
                'features' => ['Isolation phonique', 'Isolation thermique', '5 ans de garantie', 'Couleurs variées'],
                'order' => 1,
            ],
            [
                'title_fr' => 'Fenêtres en Aluminium',
                'title_ar' => 'نوافذ الألمنيوم',
                'description_fr' => 'Fenêtres en aluminium de haute technologie, double vitrage, bloquent le bruit et le froid. Grandes conceptions modernes qui laissent entrer la lumière tout en préservant l\'intimité.',
                'description_ar' => 'نوافذ ألمنيوم تقنية عالية، زجاج مزدوج، كتقطع الصداع والبرد. تصاميم كبيرة مودرن كتدخل الضو و كتحافظ على الخصوصية.',
                'icon' => '🪟',
                'image' => 'https://images.unsplash.com/photo-1503708990367-c247970890d1?w=800&q=80',
                'features' => ['Double vitrage', 'Isolation acoustique', 'Design moderne', 'Aluminium premium'],
                'order' => 2,
            ],
            [
                'title_fr' => 'Marbre Naturel & Artificiel',
                'title_ar' => 'الرخام الطبيعي والصناعي',
                'description_fr' => 'Marbre pour cuisines, escaliers, sols et salles de bain. Finition précise avec CNC. Marbre local et importé: Carrare, Marquina, Travertin. La touche finale qui donne du luxe.',
                'description_ar' => 'رخام للمطابخ، الدروج، الأرضيات، والحمامات. خدمة متقونة بالـ CNC. رخام محلي ومستورد: كرارة، ماركينا، ترافرتين. اللمسة الأخيرة اللي كتعطي الفخامة.',
                'icon' => '🏛️',
                'image' => 'https://images.unsplash.com/photo-1600607686527-6fb886090705?w=800&q=80',
                'features' => ['Marbre de Carrare', 'Marquina', 'Travertin', 'Découpe CNC précise'],
                'order' => 3,
            ],
            [
                'title_fr' => 'Vasques en Porcelaine',
                'title_ar' => 'أحواض البورسلان Vasque',
                'description_fr' => 'Lavabos modernes pour salles de bain et toilettes, designs suspendus ou sur meuble. Porcelaine anti-taches et facile à nettoyer. Nous fabriquons sur mesure selon votre espace.',
                'description_ar' => 'أحواض مودرن للحمامات والطواليط، تصاميم معلقة ولا فوق الخزانة. بورسلان ضد البقع وساهل في التنظيف. كنديرو القياس على حسب بلاصتك.',
                'icon' => '🚿',
                'image' => 'https://images.unsplash.com/photo-1584622050111-993a726e56d9?w=800&q=80',
                'features' => ['Sur mesure', 'Porcelaine premium', 'Anti-taches', 'Design suspendu ou sur meuble'],
                'order' => 4,
            ],
            [
                'title_fr' => 'Finitions & Décoration Intérieure',
                'title_ar' => 'التشطيبات والديكور الداخلي',
                'description_fr' => 'Nous nous occupons de tout: peinture, plâtre, éclairage, jusqu\'aux dernières touches. Coordination complète avec portes et marbre pour un style uniforme et luxueux.',
                'description_ar' => 'كنتكفلو بكلشي من الصباغة، الجبس، الإنارة، حتى للمسات الأخيرة. تنسيق كامل مع الأبواب والرخام باش يخرج لك ستايل موحد فخم.',
                'icon' => '🎨',
                'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=800&q=80',
                'features' => ['Peinture', 'Plâtre', 'Éclairage', 'Coordination complète'],
                'order' => 5,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
