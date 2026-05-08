<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-background">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mini Stock Manager') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: true, mobileMenuOpen: false }" class="min-h-screen bg-background">
            
            {{-- Mobile Header --}}
            <div class="lg:hidden fixed top-0 left-0 right-0 z-50 flex items-center justify-between h-14 px-4 bg-background border-b border-border">
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 bg-accent rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-accent-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-foreground tracking-tight">StockManager</span>
                </div>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg text-muted-foreground hover:bg-secondary hover:text-foreground transition-colors">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu Overlay --}}
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileMenuOpen = false"
                 class="lg:hidden fixed inset-0 z-40 bg-black/60 backdrop-blur-sm"
                 x-cloak>
            </div>

            {{-- Mobile Sidebar --}}
            <aside x-show="mobileMenuOpen"
                   x-transition:enter="transition ease-out duration-200"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-150"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="-translate-x-full"
                   class="lg:hidden fixed top-14 left-0 bottom-0 z-50 w-64 bg-background border-r border-border overflow-y-auto"
                   x-cloak>
                @include('layouts.partials.sidebar-content')
            </aside>
            
            {{-- Desktop Sidebar --}}
            <aside :class="sidebarOpen ? 'w-64' : 'w-[72px]'"
                   class="hidden lg:flex flex-col fixed left-0 top-0 bottom-0 z-40 bg-background border-r border-border transition-all duration-300 ease-in-out">
                
                {{-- Sidebar Header --}}
                <div class="flex items-center h-14 px-4 border-b border-border">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-accent-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <span x-show="sidebarOpen" x-transition class="text-sm font-semibold text-foreground tracking-tight truncate">StockManager</span>
                    </div>
                </div>

                @include('layouts.partials.sidebar-content')

                {{-- Collapse Button --}}
                <div class="mt-auto p-3 border-t border-border">
                    <button @click="sidebarOpen = !sidebarOpen" 
                            class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-muted-foreground hover:bg-secondary hover:text-foreground transition-colors">
                        <svg :class="sidebarOpen ? '' : 'rotate-180'" class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                        <span x-show="sidebarOpen" x-transition class="text-xs">Collapse</span>
                    </button>
                </div>
            </aside>

            {{-- Main Content --}}
            <main :class="sidebarOpen ? 'lg:pl-64' : 'lg:pl-[72px]'" 
                  class="min-h-screen pt-14 lg:pt-0 transition-all duration-300 ease-in-out">
                {{ $slot }}
            </main>
        </div>

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </body>
</html>
