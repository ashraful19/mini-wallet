<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Mini Wallet') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased h-full">
    <div class="h-full grid lg:grid-cols-2">
        <div class="flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8 lg:px-12">
            <div id="app" class="w-full max-w-md">
                @yield('content')
            </div>
        </div>
        <div class="hidden lg:block relative bg-muted">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/20 via-primary/10 to-background/20"></div>
            <div class="relative h-full flex flex-col items-center justify-center p-12 text-center">
                <div class="space-y-8 max-w-md">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-primary/10 border-2 border-primary/20">
                        <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="space-y-3">
                        <h2 class="text-3xl font-bold tracking-tight">Mini Wallet</h2>
                        <p class="text-muted-foreground text-base">
                            Secure, fast, and reliable money transfers. Send and receive payments with ease.
                        </p>
                    </div>
                    <div class="flex flex-col gap-4 text-sm text-left">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-muted-foreground">Real-time transaction updates with Pusher</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-muted-foreground">Secure and encrypted money transfers</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-muted-foreground">Low commission rates - only 1.5%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

