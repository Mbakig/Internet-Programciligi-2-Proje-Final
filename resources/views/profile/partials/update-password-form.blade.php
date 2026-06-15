<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Şifreyi Güncelle</h2>
        <p class="mt-1 text-sm text-gray-600">Güvende kalmak için hesabınızın uzun ve rastgele bir şifre kullandığından emin olun.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf @method('put')

        <div>
            <x-input-label for="current_password" value="Mevcut Şifre" />
            <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error class="mt-2" :messages="$errors->updatePassword->get('current_password')" />
        </div>

        <div>
            <x-input-label for="password" value="Yeni Şifre" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error class="mt-2" :messages="$errors->updatePassword->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Yeni Şifre Tekrar" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error class="mt-2" :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-[#C1908B] hover:bg-[#a37571] border-none">ŞİFREYİ KAYDET</x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">Kaydedildi.</p>
            @endif
        </div>
    </form>
</section>