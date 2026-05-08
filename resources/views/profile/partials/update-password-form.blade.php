<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                Password Saat Ini
            </label>
            <input id="update_password_current_password" 
                   name="current_password" 
                   type="password" 
                   class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm text-foreground 
                          focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all" 
                   autocomplete="current-password" />
            @if ($errors->updatePassword->has('current_password'))
                <p class="text-destructive text-xs mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                Password Baru
            </label>
            <input id="update_password_password" 
                   name="password" 
                   type="password" 
                   class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm text-foreground 
                          focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all" 
                   autocomplete="new-password" />
            @if ($errors->updatePassword->has('password'))
                <p class="text-destructive text-xs mt-1">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                Konfirmasi Password
            </label>
            <input id="update_password_password_confirmation" 
                   name="password_confirmation" 
                   type="password" 
                   class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm text-foreground 
                          focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all" 
                   autocomplete="new-password" />
            @if ($errors->updatePassword->has('password_confirmation'))
                <p class="text-destructive text-xs mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" 
                    class="px-5 py-2 bg-accent text-accent-foreground text-sm font-medium rounded-lg 
                           hover:bg-accent/90 transition-all shadow-lg shadow-accent/20">
                Simpan
            </button>

            @if (session('status') === 'password-updated')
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
