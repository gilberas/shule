<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SchoolMentor') }} — School Management System</title>

        <!-- Typography: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans antialiased bg-[#F5F5F8] text-[#252633]">
        <div class="min-h-screen flex flex-col justify-center items-center py-12 sm:px-6 lg:px-8">
            <div class="sm:mx-auto sm:w-full sm:max-w-md flex flex-col items-center">
                <a href="/" class="transition-transform hover:scale-105">
                    <x-application-logo />
                </a>
                <p class="mt-2 text-center text-xs font-medium text-[#858795]">
                    Comprehensive School Management System for Tanzania
                </p>
            </div>

            <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4">
                <div class="bg-white py-8 px-6 shadow-sm border border-[#E9E9EF] sm:rounded-2xl sm:px-10">
                    {{ $slot }}
                </div>
            </div>

            <div class="mt-8 text-center text-xs text-[#858795]">
                &copy; {{ date('Y') }} SchoolMentor SMS. Built for Primary & Secondary Schools in Tanzania.
            </div>
        </div>
    </body>
</html>
