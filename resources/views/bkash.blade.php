<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bkash') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <form action="{{ route('bkash.save') }}" method="post">
                    @csrf
                    <div class="mt-3">
                        <x-input-label for="live_link" :value="__('Live Link')" />
                        <x-text-input id="live_link" name="live_link" type="text" class="mt-1 block w-full" :value="old('live_link',$bkash->live_link)" required autofocus autocomplete="live_link" />
                        <x-input-error class="mt-2" :messages="$errors->get('live_link')" />
                    </div>
                    <div class="mt-3">
                        <x-input-label for="sandbox_link" :value="__('Sandbox Link')" />
                        <x-text-input id="sandbox_link" name="sandbox_link" type="text" class="mt-1 block w-full" :value="old('sandbox_link',$bkash->sandbox_link)" required autofocus autocomplete="sandbox_link" />
                        <x-input-error class="mt-2" :messages="$errors->get('sandbox_link')" />
                    </div>
                    <div class="mt-3">
                        <x-input-label for="username" :value="__('Username')" />
                        <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username',$bkash->username)" required autofocus autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('username')" />
                    </div>
                    <div class="mt-3">
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" name="password" type="text" class="mt-1 block w-full" :value="old('password',$bkash->password)" required autofocus autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                    </div>
                    <div class="mt-3">
                        <x-input-label for="app_key" :value="__('App Key')" />
                        <x-text-input id="app_key" name="app_key" type="text" class="mt-1 block w-full" :value="old('app_key',$bkash->app_key)" required autofocus autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('app_key')" />
                    </div>
                    <div class="mt-3">
                        <x-input-label for="app_secret" :value="__('App Secret')" />
                        <x-text-input id="app_secret" name="app_secret" type="text" class="mt-1 block w-full" :value="old('app_secret',$bkash->app_secret)" required autofocus autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('app_secret')" />
                    </div>
                    <div class="mt-3">
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
