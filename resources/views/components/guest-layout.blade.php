<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #0d0d0d;
            color: #ffffff;
        }
        
        .abstract-bg {
            background-image: url('https://images.unsplash.com/photo-1635776062127-d379bfcba9f8?q=80&w=2832&auto=format&fit=crop'); 
            background-size: cover;
            background-position: center;
        }

        .glass-card {
            background: rgba(22, 22, 22, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .form-input {
            background: rgba(255, 255, 255, 0.03); 
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: #10b981; /* Emerald 500 */
            box-shadow: 0 0 0 1px #10b981;
            outline: none;
        }

        /* Custom scrollbar for better aesthetics */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #111; 
        }
        ::-webkit-scrollbar-thumb {
            background: #333; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #444; 
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center abstract-bg p-4 relative overflow-y-auto">
    <!-- Overlay for better text contrast if bg is too bright -->
    <div class="absolute inset-0 bg-black/40 pointer-events-none"></div>

    <div class="w-full max-w-6xl z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <!-- Main Content Area -->
        {{ $slot }}

        <!-- Right Side Marketing Text (Visible on LG screens) -->
        <div class="hidden lg:block text-right space-y-8">
            <h1 class="text-6xl font-normal leading-tight tracking-tight text-white/90">
                One Source Of Truth <br>
                For Every Workflow
            </h1>
            <p class="text-xl text-white/60 font-light max-w-lg ml-auto leading-relaxed">
                Bring every spreadsheet, PDF, and email into a single platform. Let AI surface what matters in seconds.
            </p>
            
            <div class="flex justify-end gap-2 pt-4">
                <div class="w-8 h-2 bg-emerald-500 rounded-full"></div>
                <div class="w-2 h-2 bg-white/30 rounded-full"></div>
                <div class="w-2 h-2 bg-white/30 rounded-full"></div>
            </div>
        </div>
    </div>
</body>
</html>
