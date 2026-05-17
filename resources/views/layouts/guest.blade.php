<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'InternHub') }} — Authentication & Access Portal</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
        <meta name="description" content="Securely sign in or register on InternHub to access premium internships, recruit next-gen talents, and automate official Convention de Stage documents.">
        <meta name="keywords" content="internships Morocco, stage Maroc, Convention de Stage, Casablanca, Rabat, Marrakech, tech placement, engineering stages">
        <meta name="robots" content="index, nofollow">
        <meta property="og:title" content="InternHub — Authentication & Access Portal">
        <meta property="og:description" content="Access Morocco's direct placement ecosystem. Log in to your student tracker or company evaluation board.">
        <meta property="og:image" content="{{ asset('logo.png') }}">
        <meta property="og:type" content="website">

        <!-- Fonts: Outfit (Sans) and Playfair Display (Serif Accent) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Outfit', ui-sans-serif, system-ui, sans-serif;
            }
            .serif-title {
                font-family: 'Playfair Display', Georgia, serif;
            }
        </style>
    </head>
    <body class="antialiased text-brand-taupe bg-[#F7F5F0]">
        <!-- Ambient animated mesh overlay for authentic brand depth -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none z-0 opacity-40">
            <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-[#E5ECE7] filter blur-3xl"></div>
            <div class="absolute top-1/4 -right-40 w-96 h-96 rounded-full bg-[#EFECE6] filter blur-3xl"></div>
        </div>

        <div class="relative z-10 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-4 flex justify-center">
                <a href="/">
                    <x-application-logo class="h-14 w-auto object-contain" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white border border-brand-bone/60 shadow-sm sm:rounded-3xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
