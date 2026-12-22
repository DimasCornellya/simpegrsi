<div class="p-4">
  <h2 class="pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-300 dark:text-white dark:border-gray-600">
    Detail Insentif: {{ $insentif->pegawai->nama_lengkap ?? '-' }}
  </h2>

  {{-- Tabel Ringkasan Insentif --}}
  <table class="w-full text-left border border-gray-300 border-collapse dark:border-gray-600">
    {{-- ... Baris Periode, Bruto, Total Potongan, Netto ... --}}
  </table>

  {{-- Tabel Rincian Potongan Insentif --}}
  <h3 class="mt-6 text-lg font-bold text-gray-800 dark:text-white">Rincian Potongan Insentif:</h3>
  <table class="w-full mt-2 text-left border border-gray-300 border-collapse dark:border-gray-600">
    <thead>
      <tr class="bg-gray-100 dark:bg-gray-700">
        <th class="px-4 py-2 font-semibold text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
          Nama Potongan</th>
        <th
          class="px-4 py-2 font-semibold text-right text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
          Jumlah</th>
      </tr>
    </thead>
    <tbody>
      @forelse($insentif->riwayatPotonganInsentif as $potongan)
        <tr>
          <td class="px-4 py-2 text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
            {{ $potongan->nama_potongan }}</td>
          <td class="px-4 py-2 text-right text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
            Rp{{ number_format($potongan->jumlah_potongan, 0, ',', '.') }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="2"
            class="px-4 py-2 text-center text-gray-500 border border-gray-300 dark:text-gray-400 dark:border-gray-600">
            Tidak ada rincian potongan.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
