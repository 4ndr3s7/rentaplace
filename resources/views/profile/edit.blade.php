<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <div class="mb-6 flex items-center gap-4">
                        <img
                            src="{{ $user->photo ? asset('storage/' . $user->photo) : asset('images/default-avatar.svg') }}"
                            alt="Foto de perfil de {{ $user->name }}"
                            class="h-38 w-38 rounded-full object-cover border border-gray-200"
                            style="width:150px; height:150px;"
                        />
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ __('Tu foto de perfil') }}</h3>
                            <p class="text-sm text-gray-600">{{ __('Actualiza aquí tu imagen de perfil.') }}</p>
                        </div>
                    </div>

                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
