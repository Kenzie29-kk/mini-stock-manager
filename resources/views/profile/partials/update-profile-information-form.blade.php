<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                Nama
            </label>
            <input id="name" 
                   name="name" 
                   type="text" 
                   class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm text-foreground 
                          focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all" 
                   value="{{ old('name', $user->name) }}" 
                   required 
                   autofocus 
                   autocomplete="name" />
            @error('name')
                <p class="text-destructive text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                Email
            </label>
            <input id="email" 
                   name="email" 
                   type="email" 
                   class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm text-foreground 
                          focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all" 
                   value="{{ old('email', $user->email) }}" 
                   required 
                   autocomplete="username" />
            @error('email')
                <p class="text-destructive text-xs mt-1">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-muted-foreground">
                        Email Anda belum terverifikasi.
                        <button form="send-verification" class="underline text-accent hover:text-accent/80 transition-colors">
                            Klik untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-accent">
                            Link verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" 
                    class="px-5 py-2 bg-accent text-accent-foreground text-sm font-medium rounded-lg 
                           hover:bg-accent/90 transition-all shadow-lg shadow-accent/20">
                Simpan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-accent">
                    Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
