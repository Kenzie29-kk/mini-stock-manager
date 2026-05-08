<x-app-layout>
    <div class="min-h-screen">
        {{-- Header --}}
        <header class="sticky top-0 z-30 bg-background/80 backdrop-blur-md border-b border-border">
            <div class="flex items-center justify-between h-14 px-6">
                <div>
                    <h1 class="text-lg font-semibold text-foreground">Pengaturan Profil</h1>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <div class="p-6">
            <div class="max-w-2xl space-y-6">
                {{-- Update Profile Information --}}
                <div class="bg-card border border-border rounded-xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-border">
                        <h2 class="text-sm font-semibold text-foreground">Informasi Profil</h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Perbarui informasi profil dan alamat email akun Anda.</p>
                    </div>
                    <div class="p-6">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                {{-- Update Password --}}
                <div class="bg-card border border-border rounded-xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-border">
                        <h2 class="text-sm font-semibold text-foreground">Ubah Password</h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Pastikan akun Anda menggunakan password yang panjang dan acak untuk keamanan.</p>
                    </div>
                    <div class="p-6">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                {{-- Delete Account --}}
                <div class="bg-card border border-destructive/20 rounded-xl overflow-hidden">
                    <div class="px-6 py-5 border-b border-border">
                        <h2 class="text-sm font-semibold text-destructive">Hapus Akun</h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Setelah akun Anda dihapus, semua data akan dihapus secara permanen.</p>
                    </div>
                    <div class="p-6">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
