<section class="space-y-4">
    <button type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="px-4 py-2 bg-destructive/10 text-destructive text-sm font-medium rounded-lg 
                   hover:bg-destructive/20 transition-all">
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-card">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-foreground">
                Apakah Anda yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-sm text-muted-foreground">
                Setelah akun Anda dihapus, semua data akan dihapus secara permanen. Silakan masukkan password untuk mengonfirmasi penghapusan akun.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Password</label>
                <input id="password"
                       name="password"
                       type="password"
                       class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm text-foreground 
                              focus:outline-none focus:ring-2 focus:ring-destructive/50 focus:border-destructive transition-all"
                       placeholder="Password" />
                @if ($errors->userDeletion->has('password'))
                    <p class="text-destructive text-xs mt-1">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" 
                        x-on:click="$dispatch('close')"
                        class="px-4 py-2 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-destructive text-destructive-foreground text-sm font-medium rounded-lg 
                               hover:bg-destructive/90 transition-all">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
