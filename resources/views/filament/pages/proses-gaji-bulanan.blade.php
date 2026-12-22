<x-filament-panels::page>
  <x-filament::card>
    <div class="mb-4">
      <h2 class="text-lg font-medium text-gray-900 dark:text-white">Formulir Proses Gaji</h2>
      <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
        Ikuti langkah berikut: 1. Pilih Periode, 2. Buat & Koreksi Draf Gaji, 3. Simpan Data Gaji.
      </p>
    </div>
    <div>{{ $this->form }}</div>
    <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
      <x-filament::button wire:click="generateDraf" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="generateDraf">Buat Draf Gaji</span>
        <span wire:loading wire:target="generateDraf">Memproses...</span>
      </x-filament::button>
    </div>
  </x-filament::card>

  @if ($draftGenerated)
    <div class="mt-6">
      @if (!empty($data_pegawai))
        <x-filament::card>
          <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">
            Pratinjau Gaji Periode: {{ $this->getSelectedPeriodAsString() }}
          </h3>

          {{-- Tampilan Tabel Desktop --}}
          <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-white/5">
                <tr>
                  <th class="px-4 py-3 font-semibold text-left text-gray-700 dark:text-white">Nama Pegawai</th>
                  <th class="px-4 py-3 font-semibold text-left text-gray-700 dark:text-white">Rincian Pendapatan</th>
                  <th class="px-4 py-3 font-semibold text-left text-gray-700 dark:text-white">Rincian Potongan</th>
                  <th class="px-4 py-3 font-semibold text-left text-gray-700 dark:text-white">Total Pendapatan</th>
                  <th class="px-4 py-3 font-semibold text-left text-gray-700 dark:text-white">Total Potongan</th>
                  <th class="px-4 py-3 font-semibold text-left text-gray-700 dark:text-white">Gaji Bersih</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($data_pegawai as $index => $gaji)
                  <tr wire:key="gaji-desktop-{{ $index }}">
                    <td class="px-4 py-3 align-top">
                      <p class="font-medium text-gray-900 dark:text-white">{{ $gaji['nama_pegawai'] }}</p>
                      <p class="text-xs text-gray-500 dark:text-gray-400">{{ $gaji['no_induk'] }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs align-top">
                      <p>Gaji Pokok: <span class="font-semibold">{{ number_format($gaji['gaji_pokok']) }}</span></p>
                      @if (!empty($gaji['detail_tunjangan']))
                        <ul class="pl-4 list-disc">
                          @foreach ($gaji['detail_tunjangan'] as $tunjangan)
                            <li>{{ $tunjangan['nama'] }}: <span
                                class="font-semibold">{{ number_format($tunjangan['jumlah']) }}</span></li>
                          @endforeach
                        </ul>
                      @endif
                      @if ($gaji['total_honor'] > 0)
                        <p>Honor: <span class="font-semibold">{{ number_format($gaji['total_honor']) }}</span></p>
                      @endif
                    </td>
                    <td class="px-4 py-3 text-xs align-top">
                      @if (!empty($gaji['detail_potongan']))
                        <ul class="pl-4 list-disc">
                          @foreach ($gaji['detail_potongan'] as $potongan)
                            <li>{{ $potongan['nama'] }}: <span
                                class="font-semibold">{{ number_format($potongan['jumlah']) }}</span></li>
                          @endforeach
                        </ul>
                      @endif
                    </td>
                    <td class="px-4 py-3">
                      <input type="text" inputmode="decimal"
                        wire:model.live="data_pegawai.{{ $index }}.total_pendapatan" x-data="{}"
                        x-mask:dynamic="$money($input, ',', '.', 0)"
                        class="block w-full text-base transition duration-75 border-gray-300 rounded-lg shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </td>
                    <td class="px-4 py-3">
                      <input type="text" inputmode="decimal"
                        wire:model.live="data_pegawai.{{ $index }}.total_potongan" x-data="{}"
                        x-mask:dynamic="$money($input, ',', '.', 0)"
                        class="block w-full text-base transition duration-75 border-gray-300 rounded-lg shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </td>
                    <td class="px-4 py-3">
                      <input type="text" inputmode="decimal"
                        wire:model.live="data_pegawai.{{ $index }}.sisa_gaji" x-data="{}"
                        x-mask:dynamic="$money($input, ',', '.', 0)"
                        class="block w-full text-base transition duration-75 border-gray-300 rounded-lg shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </x-filament::card>
      @else
        <x-filament::card class="text-center">
          <div class="flex flex-col items-center justify-center p-6">
            <p class="font-medium text-gray-700 dark:text-gray-300">Tidak Ada Data Ditemukan</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada pegawai aktif yang ditemukan untuk periode
              yang dipilih.</p>
          </div>
        </x-filament::card>
      @endif
    </div>
  @endif
  </x-filament::page>
