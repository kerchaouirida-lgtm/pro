<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>اتصل بنا - KERCHAOUI SM</title>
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
                        <a href="{{ route('services') }}" class="text-gray-700 hover:text-gray-900 font-medium">خدماتنا</a>
                        <a href="{{ route('contact') }}" class="text-gray-900 font-bold">اتصل بنا</a>
                    </div>
                </div>
                <a href="tel:0662079290" class="gold-text font-bold text-lg">📞 0662079290</a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="gradient-bg text-white pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">اتصل بنا</h1>
            <p class="text-xl text-gray-300">نحن هنا للإجابة على جميع أسئلتك</p>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4">
            @if(session('success'))
            <div class="bg-green-500 text-white p-6 rounded-xl mb-8 text-center">
                <p class="text-xl">{{ session('success') }}</p>
            </div>
            @endif

            <div class="bg-white rounded-xl p-8 shadow-xl">
                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-bold mb-2 text-lg">الاسم الكامل</label>
                            <input type="text" name="name" required class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500 transition">
                        </div>
                        <div>
                            <label class="block font-bold mb-2 text-lg">رقم الهاتف</label>
                            <input type="tel" name="phone" required class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500 transition">
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="block font-bold mb-2 text-lg">الخدمة المطلوبة</label>
                        <select name="service" required class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500 transition">
                            <option value="">اختر الخدمة...</option>
                            <option value="الأبواب">🚪 الأبواب U-PVC و الألمنيوم</option>
                            <option value="النوافذ">🪟 نوافذ الألمنيوم</option>
                            <option value="الرخام">🏛️ الرخام الطبيعي والصناعي</option>
                            <option value="الأحواض">🚿 أحواض البورسلان</option>
                            <option value="الديكور">🎨 التشطيبات والديكور</option>
                            <option value="أخرى">أخرى</option>
                        </select>
                    </div>
                    <div class="mt-6">
                        <label class="block font-bold mb-2 text-lg">الرسالة</label>
                        <textarea name="message" rows="5" required class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-500 transition"></textarea>
                    </div>
                    <button type="submit" class="w-full gradient-bg text-white font-bold py-4 rounded-lg mt-8 hover:opacity-90 transition text-lg">
                        إرسال الطلب
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="text-4xl mb-3">📞</div>
                    <h3 class="font-bold text-lg mb-2">الهاتف</h3>
                    <a href="tel:0662079290" class="gold-text text-xl font-bold">0662079290</a>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="text-4xl mb-3">📍</div>
                    <h3 class="font-bold text-lg mb-2">العنوان</h3>
                    <p class="text-gray-600">مراكش، المغرب</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="text-4xl mb-3">⏰</div>
                    <h3 class="font-bold text-lg mb-2">ساعات العمل</h3>
                    <p class="text-gray-600">9:00 - 18:00</p>
                </div>
            </div>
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
