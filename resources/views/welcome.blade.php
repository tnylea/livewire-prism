<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="w-screen h-screen flex items-center bg-stone-100 justify-center">
        <div class="w-full max-w-7xl gap-5 mx-auto flex items-stretch">
            <div class="h-full flex-1 p-10 space-y-5 rounded-xl bg-white shadow-sm">
                <h2 class="text-xl font-semibold">Simple Prompt and Response</h2>
                <livewire:response />
            </div>
            <div class="h-full flex-1 p-10 space-y-5 rounded-xl bg-white shadow-sm">
                <h2 class="text-xl font-semibold">Send Messages Back and Forth</h2>
                <livewire:messages />
            </div>
            <div class="h-full flex-1 p-10 space-y-5 rounded-xl bg-white shadow-sm">
                <h2 class="text-xl font-semibold">Streamer</h2>
                <livewire:streamer />
            </div>
        </div>
    </body>
</html>
