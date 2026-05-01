<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>خدماتنا - KERCHAOUI SM</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Cairo', 'Instrument Sans', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1b1b18 0%, #2d2d2a 100%); }
        .gold-text { color: #d4af37; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-2xl font-bold gradient-bg text-white px-4 py-2 rounded-lg">KERCHAOUI SM</a>
                    <div class="hidden md:flex gap-6">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-gray-900 font-medium">الرئيسية</a>
                        <a href="{{ route('services') }}" class="text-gray-900 font-bold">خدماتنا</a>
                        <a href="#contact" class="text-gray-700 hover:text-gray-900 font-medium">اتصل بنا</a>
                    </div>
                </div>
                <a href="tel:0662079290" class="gold-text font-bold text-lg">📞 0662079290</a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="gradient-bg text-white pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">خدماتنا</h1>
            <p class="text-xl text-gray-300">نقدم لكم حلولاً متكاملة للتشطيب والديكور</p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($services as $service)
                <div class="bg-white rounded-xl overflow-hidden shadow-lg border border-gray-200 hover:shadow-xl transition">
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $service->image }}" alt="{{ $service->title_ar }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-4 right-4 text-5xl bg-white rounded-full p-3 shadow-lg">{{ $service->icon }}</div>
                        <div class="absolute bottom-4 left-4">
                            <h2 class="text-2xl font-bold text-white mb-1">{{ $service->title_ar }}</h2>
                            <p class="text-gray-300 text-sm">{{ $service->title_fr }}</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 mb-4 leading-relaxed">{{ $service->description_ar }}</p>
                        <p class="text-gray-500 text-sm mb-6">{{ $service->description_fr }}</p>

                        @if($service->features)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="font-bold mb-3">المميزات:</h3>
                            <ul class="space-y-2">
                                @foreach($service->features as $feature)
                                <li class="flex items-center gap-2 text-gray-600">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    {{ $feature }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="gradient-bg text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">شكون قال الفخامة غالية؟</h2>
            <p class="text-xl text-gray-300 mb-8">
                L'atelier de Marrakech كيوفر لك تشطيبات راقية بلا ما تخرّج فلوسك كاملين
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-white text-gray-900 px-8 py-4 rounded-lg font-bold hover:bg-gray-100 transition">
                اطلب تسعيرة مجانية
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} KERCHAOUI SM - L'atelier de Marrakech</p>
        </div>
    </footer>
</body>
</html>
