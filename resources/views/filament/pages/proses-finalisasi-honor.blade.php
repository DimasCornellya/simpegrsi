<x-filament-panels::page>
  <x-filament::card>
    <div class="md:col-span-2">{{ $this->form }}</div>
    <div class="pt-4 mt-4 border-t dark:border-gray-700">
      <x-filament::button wire:click="generateDraf" wire:loading.attr="disabled">
        <span wire:loading.remove>Buat Draf Honor</span><span wire:loading>Memproses...</span>
      </x-filament::button>
    </div>
  </x-filament::card>

  @if ($draftGenerated)
    <div class="mt-6">
      @if (!empty($data_pegawai))
        <x-filament::card>
          <h3 class="mb-4 text-lg font-medium dark:text-white">Pratinjau Proses Honor Periode:
            {{ $this->getSelectedPeriodAsString() }}</h3>
          <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full text-sm divide-y dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-white/5">
                <tr>
                  <th class="px-4 py-3 font-semibold text-left dark:text-white">Nama Pegawai</th>
                  {{-- PERBAIKAN: Urutan Kolom Diperbaiki --}}
                  <th class="px-4 py-3 font-semibold text-left dark:text-white">Rincian Penerimaan</th>
                  <th class="px-4 py-3 font-semibold text-left dark:text-white">Rincian Potongan</th>
                  <th class="px-4 py-3 font-semibold text-left dark:text-white">Total Honor Bruto</th>
                  <th class="px-4 py-3 font-semibold text-left dark:text-white">Total Potongan</th>
                  <th class="px-4 py-3 font-semibold text-left dark:text-white">Total Honor Netto</th>
                </tr>
              </thead>
              <tbody class="divide-y dark:divide-gray-700">
                @foreach ($data_pegawai as $index => $data)
                  <tr wire:key="honor-desktop-{{ $index }}">
                    <td class="px-4 py-3 align-top">
                      <p class="font-medium text-gray-900 dark:text-white">{{ $data['nama_pegawai'] }}</p>
                      <p class="text-xs text-gray-500 dark:text-gray-400">{{ $data['no_induk'] }}</p>
                    </td>
                    {{-- PERBAIKAN: Kolom Rincian Penerimaan dipisah --}}
                    <td class="px-4 py-3 text-xs align-top">
                      @if (!empty($data['detail_honor_diterima']))
                        <ul class="pl-4 list-disc">
                          @foreach ($data['detail_honor_diterima'] as $detail)
                            <li>{{ $detail['nama_jenis_honor'] }}: <span
                                class="font-semibold">{{ number_format($detail['jumlah_bruto']) }}</span></li>
                          @endforeach
                        </ul>
                      @endif
                    </td>
                    {{-- Kolom Rincian Potongan --}}
                    <td class="px-4 py-3 text-xs align-top">
                      @if (!empty($data['detail_potongan']))
                        <ul class="pl-4 list-disc">
                          @foreach ($data['detail_potongan'] as $potongan)
                            <li>{{ $potongan['nama'] }}: <span
                                class="font-semibold">{{ number_format($potongan['jumlah']) }}</span></li>
                          @endforeach
                        </ul>
                      @endif
                    </td>
                    <td class="px-4 py-3">
                      <input type="text" inputmode="decimal" wire:model.live="data_pegawai.{{ $index }}.bruto"
                        x-data="{}" x-mask:dynamic="$money($input, ',', '.', 0)"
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
                        wire:model.live="data_pegawai.{{ $index }}.netto" x-data="{}"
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
            <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada honor berstatus 'Draft' untuk periode ini.
            </p>
          </div>
        </x-filament::card>
      @endif
    </div>
  @endif
</x-filament-panels::page>
