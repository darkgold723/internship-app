<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Student Internship Application System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Fix autofill background kuning/biru browser */
            input:-webkit-autofill,
            input:-webkit-autofill:hover,
            input:-webkit-autofill:focus,
            input:-webkit-autofill:active {
                -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
                -webkit-text-fill-color: #111827 !important;
                transition: background-color 5000s ease-in-out 0s;
                caret-color: #111827;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-gray-100 via-blue-50 to-gray-100">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">

            <!-- HEADER TITLE -->
            <div class="mb-8 text-center">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-600 rounded-2xl mb-4 shadow-lg shadow-blue-200">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-extrabold text-blue-800 tracking-tight">
                    STUDENT INTERNSHIP APPLICATION SYSTEM
                </h1>
                <p class="text-gray-500 mt-2">University Faculty Portal</p>
            </div>

            <!-- FORM CARD -->
            <div class="w-full sm:max-w-md mt-2 px-8 py-10 bg-white shadow-xl overflow-hidden sm:rounded-2xl border-t-4 border-blue-600 ring-1 ring-gray-200">
                {{ $slot }}
            </div>

            <!-- FOOTER -->
            <div class="mt-8 text-sm text-gray-400">
                &copy; {{ date('Y') }} Student Internship Application System. All rights reserved.
            </div>
        </div>
    </body>
</html>