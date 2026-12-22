<x-filament-widgets::widget class="fi-account-widget">
    <x-filament::section>
        <div class="flex items-center gap-x-3">
            {{-- Bagian Avatar --}}
            <x-filament-panels::avatar.user :user="$user" size="w-16 h-16" />

            <div class="flex-1">
                {{-- Sapaan dan Nama User --}}
                <h2 class="text-lg font-bold tracking-tight sm:text-xl">
                    Selamat Datang, {{ $user->pegawai->nama_lengkap }}
                </h2>

                {{-- Kata Motivasi --}}
                <p class="mt-1 text-base text-gray-500 dark:text-gray-400">
                    "{{ $quote }}"
                </p>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>