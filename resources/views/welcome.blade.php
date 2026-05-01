<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KERCHAOUI SM - L'atelier de Marrakech</title>
    <meta name="description" content="خدمات التشطيب والديكور في مراكش - أبواب، نوافذ، رخام، أحواض، ديكور">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Cairo', 'Instrument Sans', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #1b1b18 0%, #2d2d2a 100%);
        }
        .gold-text {
            color: #d4af37;
        }
        .gold-border {
            border-color: #d4af37;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #d4af37;
            transition: width 0.3s;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .hero-section {
            background: linear-gradient(135deg, rgba(27,27,24,0.95) 0%, rgba(45,45,42,0.9) 100%), url('https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(212, 175, 55, 0.5); }
            50% { box-shadow: 0 0 40px rgba(212, 175, 55, 0.8); }
        }
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
        .stat-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: #25D366;
            color: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
            z-index: 1000;
            transition: all 0.3s;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(37, 211, 102, 0.6);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-2xl font-bold gradient-bg text-white px-4 py-2 rounded-lg">
                        KERCHAOUI SM
                    </a>
                    <div class="hidden md:flex gap-6">
                        <a href="{{ route('home') }}" class="nav-link text-gray-700 hover:text-gray-900 font-medium">الرئيسية</a>
                        <a href="{{ route('services') }}" class="nav-link text-gray-700 hover:text-gray-900 font-medium">خدماتنا</a>
                        <a href="#contact" class="nav-link text-gray-700 hover:text-gray-900 font-medium">اتصل بنا</a>
                    </div>
                </div>
                <a href="tel:0662079290" class="gold-text font-bold text-lg hover:opacity-80">
                    📞 0662079290
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-white pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    <span class="gold-text">L'atelier de Marrakech</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-300">
                    خدمات التشطيب والديكور الفاخرة في مراكش
                </p>
                <p class="text-lg text-gray-400 mb-8 max-w-3xl mx-auto">
                    أبواب، نوافذ، رخام، أحواض بورسلان، وديكور داخلي - كل شيء في مكان واحد
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('services') }}" class="bg-white text-gray-900 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                        اكتشف خدماتنا
                    </a>
                    <a href="#contact" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white hover:text-gray-900 transition">
                        اطلب تسعيرة مجانية
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4 gradient-bg inline-block px-6 py-2 rounded-lg text-white">
                خدماتنا
            </h2>
            <p class="text-gray-600 text-center mb-12 max-w-2xl mx-auto">
                نقدم لكم مجموعة متكاملة من خدمات التشطيب والديكور بأعلى جودة
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                <div class="service-card bg-white rounded-xl overflow-hidden shadow-lg transition-all duration-300 border border-gray-200 hover:shadow-2xl">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $service->image }}" alt="{{ $service->title_ar }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                        <div class="absolute top-2 right-2 text-4xl bg-white rounded-full p-2 shadow-lg">{{ $service->icon }}</div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 gradient-bg text-white px-3 py-1 rounded inline-block">
                            {{ $service->title_ar }}
                        </h3>
                        <h4 class="text-sm text-gray-500 mb-3 font-medium">{{ $service->title_fr }}</h4>
                        <p class="text-gray-700 mb-4 leading-relaxed">{{ $service->description_ar }}</p>
                        <p class="text-gray-500 text-sm mb-4 leading-relaxed">{{ $service->description_fr }}</p>

                        @if($service->features)
                        <ul class="space-y-2">
                            @foreach(array_slice($service->features, 0, 3) as $feature)
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('services') }}" class="inline-block gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                    عرض جميع الخدمات
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 gradient-bg text-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center stat-card rounded-2xl p-8 pulse-glow">
                    <div class="text-5xl font-bold gold-text mb-2 counter" data-target="42000">0</div>
                    <div class="text-gray-300">متابع على السوشيال</div>
                </div>
                <div class="text-center stat-card rounded-2xl p-8">
                    <div class="text-5xl font-bold gold-text mb-2 counter" data-target="15">0</div>
                    <div class="text-gray-300">سنة ديال الخبرة</div>
                </div>
                <div class="text-center stat-card rounded-2xl p-8">
                    <div class="text-5xl font-bold gold-text mb-2 counter" data-target="500">0</div>
                    <div class="text-gray-300">مشروع منجز</div>
                </div>
                <div class="text-center stat-card rounded-2xl p-8">
                    <div class="text-5xl font-bold gold-text mb-2 counter" data-target="100">0</div>
                    <div class="text-gray-300">% زبناء راضين</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4 gradient-bg inline-block px-6 py-2 rounded-lg text-white">
                معرض أعمالنا
            </h2>
            <p class="text-gray-600 text-center mb-12">شوف بعض من مشاريعنا المنجزة</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="gallery-item overflow-hidden rounded-xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&q=80" alt="مشروع 1" class="w-full h-48 object-cover transition-transform duration-500">
                </div>
                <div class="gallery-item overflow-hidden rounded-xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c1?w=400&q=80" alt="مشروع 2" class="w-full h-48 object-cover transition-transform duration-500">
                </div>
                <div class="gallery-item overflow-hidden rounded-xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=400&q=80" alt="مشروع 3" class="w-full h-48 object-cover transition-transform duration-500">
                </div>
                <div class="gallery-item overflow-hidden rounded-xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1600573472592-401b489a3cdc?w=400&q=80" alt="مشروع 4" class="w-full h-48 object-cover transition-transform duration-500">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12">
                شنو كيقولو الزبناء؟
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="flex mb-4">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-700 mb-4">"خدمة نقية وباحترافية! الرخام ديالهم خطير، والتركيب كان سريع ومنظم."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-bg rounded-full flex items-center justify-center text-white font-bold">أ</div>
                        <div>
                            <p class="font-bold">أحمد المحمدي</p>
                            <p class="text-sm text-gray-500">صاحب فيلا، مراكش</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="flex mb-4">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-700 mb-4">"الأبواب ديالهم جودة عالية والعزل الصوتي خدام مزيان. أنصح بهم!"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-bg rounded-full flex items-center justify-center text-white font-bold">ف</div>
                        <div>
                            <p class="font-bold">فاطمة الزهراء</p>
                            <p class="text-sm text-gray-500">مهندسة ديكور</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="flex mb-4">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-700 mb-4">"سعر مناسب وجودة ممتازة. فريق العمل محترفين وفي الوقت."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-bg rounded-full flex items-center justify-center text-white font-bold">م</div>
                        <div>
                            <p class="font-bold">محمد التازي</p>
                            <p class="text-sm text-gray-500">رجل أعمال</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 gradient-bg text-white text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-4xl font-bold mb-6 float-animation">باغي تصمم دار أحلامك؟</h2>
            <p class="text-xl text-gray-300 mb-8">تواصل معنا اليوم واخلينا نعتقو ليك مشروعك بأفضل جودة وسعر</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="tel:0662079290" class="bg-white text-gray-900 px-8 py-4 rounded-lg font-bold hover:bg-gray-100 transition flex items-center gap-2">
                    📞 اتصل الآن
                </a>
                <a href="https://wa.me/212662079290" class="bg-green-500 text-white px-8 py-4 rounded-lg font-bold hover:bg-green-600 transition flex items-center gap-2">
                    💬 واتساب
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 gradient-bg text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">
                اتصل بنا
            </h2>
            <p class="text-center text-gray-300 mb-12">
                شكون قال الفخامة غالية؟ تواصل معنا اليوم واحصل على تسعيرة مجانية
            </p>

            @if(session('success'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6 text-center">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="bg-white text-gray-900 rounded-xl p-8 shadow-2xl">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-bold mb-2">الاسم الكامل</label>
                        <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500">
                    </div>
                    <div>
                        <label class="block font-bold mb-2">رقم الهاتف</label>
                        <input type="tel" name="phone" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500">
                    </div>
                </div>
                <div class="mt-6">
                    <label class="block font-bold mb-2">الخدمة المطلوبة</label>
                    <select name="service" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500">
                        <option value="">اختر الخدمة...</option>
                        @foreach($services as $service)
                        <option value="{{ $service->title_ar }}">{{ $service->title_ar }}</option>
                        @endforeach
                        <option value="أخرى">أخرى</option>
                    </select>
                </div>
                <div class="mt-6">
                    <label class="block font-bold mb-2">الرسالة</label>
                    <textarea name="message" rows="4" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500"></textarea>
                </div>
                <button type="submit" class="w-full gradient-bg text-white font-bold py-4 rounded-lg mt-6 hover:opacity-90 transition">
                    إرسال الطلب
                </button>
            </form>

            <div class="text-center mt-8">
                <p class="text-xl mb-4">أو اتصل بنا مباشرة:</p>
                <a href="tel:0662079290" class="text-3xl font-bold gold-text">📞 0662079290</a>
            </div>
        </div>
    </section>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/212662079290" target="_blank" class="whatsapp-float pulse-glow">
        💬
    </a>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-6">
                <div>
                    <h3 class="text-xl font-bold gold-text mb-4">KERCHAOUI SM</h3>
                    <p class="text-gray-400">L'atelier de Marrakech</p>
                    <p class="text-gray-400 mt-2">خدمات التشطيب والديكور الفاخرة</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold gold-text mb-4">روابط سريعة</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:gold-text transition">الرئيسية</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:gold-text transition">خدماتنا</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:gold-text transition">اتصل بنا</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold gold-text mb-4">تواصل معنا</h3>
                    <p class="text-gray-400">📞 0662079290</p>
                    <p class="text-gray-400">📍 مراكش، المغرب</p>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 text-center">
                <p>&copy; {{ date('Y') }} KERCHAOUI SM - L'atelier de Marrakech</p>
            </div>
        </div>
    </footer>

    <!-- Counter Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.counter');
            const observerOptions = {
                threshold: 0.5
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = parseInt(counter.getAttribute('data-target'));
                        const duration = 2000;
                        const increment = target / (duration / 16);
                        let current = 0;

                        const updateCounter = () => {
                            current += increment;
                            if (current < target) {
                                counter.textContent = Math.floor(current).toLocaleString();
                                requestAnimationFrame(updateCounter);
                            } else {
                                counter.textContent = target.toLocaleString() + (target === 100 ? '%' : '+');
                            }
                        };
                        updateCounter();
                        observer.unobserve(counter);
                    }
                });
            }, observerOptions);

            counters.forEach(counter => observer.observe(counter));
        });
    </script>
</body>
</html>
