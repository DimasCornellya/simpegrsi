<div class="p-4">
  <h2 class="pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-300 dark:text-white dark:border-gray-600">
    Detail Gaji: {{ $gaji->pegawai->nama_lengkap ?? '-' }}
  </h2>

  {{-- Info Dasar --}}
  <table class="w-full mb-6 text-left">
    <tr>
      <th class="py-1 pr-4 font-medium text-gray-600 dark:text-gray-400" style="width: 30%;">Periode</th>
      <td class="py-1 text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($gaji->periode)->translatedFormat('F Y') }}
      </td>
    </tr>
    <tr>
      <th class="py-1 pr-4 font-medium text-gray-600 dark:text-gray-400">Status</th>
      <td class="py-1 text-gray-900 dark:text-white">{{ $gaji->pegawai->statusPegawai_pdf->nama_status_pegawai ?? '-' }}</td>
    </tr>
  </table>

  {{-- Tabel Rincian Penerimaan --}}
  <h3 class="text-lg font-bold text-gray-900 dark:text-white">Rincian Penerimaan:</h3>
  <table class="w-full mt-2 text-left border border-gray-300 border-collapse dark:border-gray-600">
    <thead>
      <tr class="bg-gray-100 dark:bg-gray-700">
        <th class="px-4 py-2 font-semibold text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
          Keterangan</th>
        <th
          class="px-4 py-2 font-semibold text-right text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
          Jumlah</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="px-4 py-2 text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">Gaji Pokok</td>
        <td class="px-4 py-2 text-right text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
          Rp{{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
      </tr>
      @foreach ($gaji->riwayatTunjangan as $tunjangan)
        <tr>
          <td class="px-4 py-2 text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
            {{ $tunjangan->nama_tunjangan }}</td>
          <td class="px-4 py-2 text-right text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
            Rp{{ number_format($tunjangan->jumlah_tunjangan, 0, ',', '.') }}</td>
        </tr>
      @endforeach
      <tr class="font-bold dark:bg-gray-700/50">
        <td class="px-4 py-2 text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">Total Penerimaan
        </td>
        <td class="px-4 py-2 text-right text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
          Rp{{ number_format($gaji->total_pendapatan, 0, ',', '.') }}</td>
      </tr>
    </tbody>
  </table>

  {{-- Tabel Rincian Potongan --}}
  <h3 class="mt-6 text-lg font-bold text-gray-900 dark:text-white">Rincian Potongan:</h3>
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
      @forelse($gaji->detailPotongan as $potongan)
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
      <tr class="font-bold dark:bg-gray-700/50">
        <td class="px-4 py-2 text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">Total Potongan
        </td>
        <td class="px-4 py-2 text-right text-gray-900 border border-gray-300 dark:text-white dark:border-gray-600">
          Rp{{ number_format($gaji->total_potongan, 0, ',', '.') }}</td>
      </tr>
    </tbody>
  </table>

  {{-- Total Akhir --}}
  <div class="flex items-center justify-between p-4 mt-6 rounded-lg bg-gray-100 dark:bg-gray-800">
    <span class="text-lg font-bold text-gray-900 dark:text-white">GAJI BERSIH DITERIMA</span>
    <span
      class="text-xl font-bold text-gray-900 dark:text-white">Rp{{ number_format($gaji->sisa_gaji, 0, ',', '.') }}</span>
  </div>
</div>
