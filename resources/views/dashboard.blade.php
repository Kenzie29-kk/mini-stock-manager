<x-app-layout>
    <div class="min-h-screen">
        {{-- Header with animation --}}
        <header class="sticky top-0 z-30 bg-background/80 backdrop-blur-md border-b border-border animate-slide-in-left">
            <div class="flex items-center justify-between h-14 px-6">
                <div>
                    <h1 class="text-lg font-semibold text-foreground">Dashboard</h1>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-secondary text-muted-foreground text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                        </svg>
                        <span>{{ now()->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <div class="p-6">
            {{-- Welcome Section with animation --}}
            <div class="mb-8 animate-initial animate-fade-in-up">
                <p class="text-muted-foreground text-sm mb-1">Selamat datang kembali,</p>
                <h2 class="text-2xl font-semibold text-foreground">{{ Auth::user()->name }}</h2>
            </div>

            {{-- Stats Grid with staggered animations --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {{-- Total Items --}}
                <div class="animate-initial animate-fade-in-up animate-delay-100 bg-card border border-border rounded-xl p-5 card-hover group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center group-hover:animate-pulse-glow transition-all duration-300">
                            <svg class="w-5 h-5 text-accent icon-hover-rotate" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Total</span>
                    </div>
                    <p class="text-3xl font-bold text-foreground mb-1 animate-count-up" style="animation-delay: 400ms;">--</p>
                    <p class="text-sm text-muted-foreground">Item dalam inventaris</p>
                </div>

                {{-- Low Stock --}}
                <div class="animate-initial animate-fade-in-up animate-delay-200 bg-card border border-border rounded-xl p-5 card-hover group hover:border-destructive/50">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-lg bg-destructive/10 flex items-center justify-center transition-all duration-300">
                            <svg class="w-5 h-5 text-destructive group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Peringatan</span>
                    </div>
                    <p class="text-3xl font-bold text-destructive mb-1 animate-count-up" style="animation-delay: 500ms;">--</p>
                    <p class="text-sm text-muted-foreground">Stok hampir habis</p>
                </div>

                {{-- Categories --}}
                <div class="animate-initial animate-fade-in-up animate-delay-300 bg-card border border-border rounded-xl p-5 card-hover group hover:border-blue-500/50">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center transition-all duration-300">
                            <svg class="w-5 h-5 text-blue-400 group-hover:animate-float" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Kategori</span>
                    </div>
                    <p class="text-3xl font-bold text-blue-400 mb-1 animate-count-up" style="animation-delay: 600ms;">--</p>
                    <p class="text-sm text-muted-foreground">Kategori aktif</p>
                </div>

                {{-- Last Update --}}
                <div class="animate-initial animate-fade-in-up animate-delay-400 bg-card border border-border rounded-xl p-5 card-hover group hover:border-purple-500/50">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center transition-all duration-300">
                            <svg class="w-5 h-5 text-purple-400 group-hover:animate-spin" style="animation-duration: 3s;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Update</span>
                    </div>
                    <p class="text-3xl font-bold text-purple-400 mb-1 animate-count-up" style="animation-delay: 700ms;">{{ now()->format('d') }}</p>
                    <p class="text-sm text-muted-foreground">{{ now()->format('F Y') }}</p>
                </div>
            </div>

            {{-- Quick Actions Section --}}
            <div class="mb-8 animate-initial animate-fade-in-up animate-delay-500">
                <h3 class="text-sm font-medium text-muted-foreground uppercase tracking-wider mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    Aksi Cepat
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    {{-- Manage Inventory --}}
                    <a href="{{ route('items.index') }}" class="group bg-card border border-border rounded-xl p-5 card-hover gradient-border">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center group-hover:bg-accent/20 transition-colors">
                                    <svg class="w-6 h-6 text-accent icon-hover-rotate" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-foreground mb-0.5 group-hover:text-accent transition-colors">Kelola Inventaris</h4>
                                    <p class="text-sm text-muted-foreground">Lihat dan kelola semua item</p>
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-muted-foreground group-hover:text-accent group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </div>
                    </a>

                    {{-- Add New Item --}}
                    <a href="{{ route('items.create') }}" class="group bg-card border border-border rounded-xl p-5 card-hover gradient-border">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center group-hover:bg-accent/20 transition-colors">
                                    <svg class="w-6 h-6 text-accent group-hover:rotate-90 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-foreground mb-0.5 group-hover:text-accent transition-colors">Tambah Item Baru</h4>
                                    <p class="text-sm text-muted-foreground">Tambahkan produk ke stok</p>
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-muted-foreground group-hover:text-accent group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </div>
                    </a>

                    {{-- Profile Settings --}}
                    <a href="{{ route('profile.edit') }}" class="group bg-card border border-border rounded-xl p-5 card-hover gradient-border">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center group-hover:bg-accent/20 transition-colors">
                                    <svg class="w-6 h-6 text-accent group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-foreground mb-0.5 group-hover:text-accent transition-colors">Pengaturan Profil</h4>
                                    <p class="text-sm text-muted-foreground">Ubah informasi akun</p>
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-muted-foreground group-hover:text-accent group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Info Card with animation --}}
            <div class="animate-initial animate-fade-in-up animate-delay-600 bg-gradient-to-br from-accent/10 via-accent/5 to-transparent border border-accent/20 rounded-2xl p-6 lg:p-8 relative overflow-hidden">
                {{-- Background decoration --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-accent/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-accent/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
                
                <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="max-w-xl">
                        <p class="text-[10px] font-medium tracking-widest text-accent uppercase mb-2 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                            Sistem Inventaris
                        </p>
                        <h3 class="text-xl lg:text-2xl font-bold text-foreground mb-3">Kelola stok dengan presisi</h3>
                        <p class="text-muted-foreground leading-relaxed">
                            Pantau arus barang masuk dan keluar secara real-time. Semua terpusat, terorganisir, dan mudah diakses dari dashboard ini.
                        </p>
                    </div>
                    <a href="{{ route('items.index') }}" 
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-accent text-accent-foreground rounded-xl font-medium text-sm hover:bg-accent/90 transition-all duration-300 shadow-lg shadow-accent/20 whitespace-nowrap btn-hover group">
                        Buka Inventaris
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
