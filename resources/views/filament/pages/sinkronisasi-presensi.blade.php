<x-filament-panels::page>

  @if (!empty($data_presensi))

    <x-filament::card>
      <h2 class="text-xl font-bold tracking-tight">
        Formulir Potongan Keterlambatan
      </h2>
      <p class="text-gray-500 dark:text-gray-400">
        Ditemukan {{ count($data_presensi) }} karyawan yang terlambat. Anda dapat menyesuaikan nominal potongan sebelum
        menyimpan.
      </p>

      <div class="mt-6">
        <x-filament-tables::container>
          <x-filament-tables::table>
            <x-slot:header>
              <x-filament-tables::header-cell>No. Induk</x-filament-tables::header-cell>
              <x-filament-tables::header-cell>Nama Karyawan</x-filament-tables::header-cell>
              <x-filament-tables::header-cell class="w-1/4">Nominal Potongan</x-filament-tables::header-cell>
            </x-slot:header>

            @foreach ($data_presensi as $index => $item)
              <x-filament-tables::row>
                <x-filament-tables::cell class="py-3">
                  {{ $item['no_induk'] }}
                </x-filament-tables::cell>
                <x-filament-tables::cell class="py-3">
                  {{ $item['full_name'] }}
                </x-filament-tables::cell>
                <x-filament-tables::cell class="py-3">
                  <x-filament::input.wrapper prefix="Rp">
                    <x-filament::input type="number"
                      wire:model.live.debounce.500ms="data_presensi.{{ $index }}.nominal_potongan" />
                  </x-filament::input.wrapper>
                </x-filament-tables::cell>
              </x-filament-tables::row>
            @endforeach
          </x-filament-tables::table>
        </x-filament-tables::container>
      </div>
    </x-filament::card>
  @else
    <x-filament::card>
      <div class="text-center">
        <div
          class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full text-primary-500 dark:text-primary-400">
          <x-heroicon-o-magnifying-glass class="h-10 w-10" />
        </div>
        <h3 class="text-lg font-semibold">Tampilkan Pratinjau</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Klik tombol "Tampilkan Pratinjau" untuk menarik data karyawan yang terlambat.
        </p>
      </div>
    </x-filament::card>

  @endif

</x-filament-panels::page>
