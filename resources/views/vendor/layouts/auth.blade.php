<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Vendor Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-emerald-800 to-emerald-950 min-h-screen flex items-center justify-center p-4">

    {{-- Flash Messages --}}
    @include('components.flash-messages')

    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center justify-center">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-store text-emerald-600 text-3xl"></i>
                </div>
            </a>
            <h1 class="text-2xl font-bold text-white mt-4">Vendor Portal</h1>
            <p class="text-emerald-200 mt-1">@yield('subtitle', 'Manage your store')</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-xl p-8">
            @yield('content')
        </div>

        {{-- Footer --}}
        <p class="text-center text-emerald-200 text-sm mt-6">
            &copy; {{ date('Y') }} Aiyman. All rights reserved.
        </p>
    </div>

</body>

</html>
