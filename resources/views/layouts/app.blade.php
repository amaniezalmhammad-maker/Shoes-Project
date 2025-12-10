<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name','Shoes Store') }}</title>
    <!-- Add your compiled CSS/JS via Vite or mix -->
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-4">
        <header class="flex justify-between items-center mb-6">
            <a href="{{ route('home') }}" class="text-2xl font-bold">متجر الأحذية</a>
            <nav>
                <a href="{{ route('cart.show') }}" class="ml-4">السلة</a>
                @auth
                    <a href="/admin" class="ml-4">لوحة الإدارة</a>
                @endauth
            </nav>
        </header>

        @if(session('success'))<div class="bg-green-100 p-2 rounded mb-4">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="bg-red-100 p-2 rounded mb-4">{{ session('error') }}</div>@endif

        @yield('content')
    </div>
</body>
</html>
