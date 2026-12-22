<div class="p-4">
  <h2 class="pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-300 dark:text-white dark:border-gray-600">
    Detail THR: {{ $thr->pegawai->nama_lengkap ?? '-' }}
  </h2>
  <table class="w-full text-left">
    <tr>
      <th class="py-1 pr-4 font-medium text-gray-600 dark:text-gray-400" style="width: 30%;">Tahun Periode</th>
      <td class="py-1 text-gray-900 dark:text-white">{{ $thr->periode_tahun }}</td>
    </tr>
    <tr>
      <th class="py-1 pr-4 font-medium text-gray-600 dark:text-gray-400">Tanggal Dibayarkan</th>
      <td class="py-1 text-gray-900 dark:text-white">
        {{ \Carbon\Carbon::parse($thr->created_at)->translatedFormat('d F Y') }}</td>
    </tr>
  </table>
  <div class="flex items-center justify-between p-4 mt-6 text-white rounded-lg bg-primary-500">
    <span class="text-lg font-bold">JUMLAH DITERIMA</span>
    <span class="text-xl font-bold">Rp{{ number_format($thr->jumlah_thr, 0, ',', '.') }}</span>
  </div>
</div>
