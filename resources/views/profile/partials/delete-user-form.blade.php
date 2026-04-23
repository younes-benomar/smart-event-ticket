<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Enter your password below to confirm the deletion.') }}
        </p>
    </header>

    <form action="{{ route('profile.destroy') }}" class="space-y-6" data-confirm="Delete your account permanently?" method="post">
        @csrf
        @method('delete')

        <div>
            <x-input-label for="delete_account_password" :value="__('Password')" />
            <x-text-input
                id="delete_account_password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
                placeholder="{{ __('Password') }}"
            />
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>

        <x-danger-button>{{ __('Delete Account') }}</x-danger-button>
    </form>
</section>
