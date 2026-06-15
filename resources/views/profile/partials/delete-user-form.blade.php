<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">Hesabı Sil</h2>
        <p class="mt-1 text-sm text-gray-600">Hesabınız silindiğinde, tüm kaynakları ve verileri kalıcı olarak silinecektir.</p>
    </header>

    <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">HESABI SİL</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf @method('delete')

            <h2 class="text-lg font-medium text-gray-900">Hesabınızı silmek istediğinizden emin misiniz?</h2>
            <p class="mt-1 text-sm text-gray-600">Lütfen silme işlemini onaylamak için şifrenizi girin.</p>

            <div class="mt-6">
                <x-input-label for="password" value="Şifre" class="sr-only" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-3/4" placeholder="Şifreniz" />
                <x-input-error class="mt-2" :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">İPTAL</x-secondary-button>
                <x-danger-button class="ms-3">HESABI KALICI OLARAK SİL</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>