<x-app-layout>
    <x-slot name="header">
        <h1 class="font-extrabold text-xl text-dark leading-tight">
            {{ __('Pengaturan Profil') }}
        </h1>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 space-y-6">
            <div class="p-6 sm:p-8 bg-white border border-line">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-line">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-line">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
