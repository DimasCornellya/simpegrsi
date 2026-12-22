<div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
  <h2 class="pb-2 mb-4 text-xl font-bold text-gray-800 border-b border-gray-300 dark:text-white dark:border-gray-600">
    Detail Honor: {{ $honor->pegawai->nama_lengkap ?? '-' }}
  </h2>

  {{-- Info Dasar --}}
  <table class="w-full mb-6 text-left">
    <tr>
      <th class="py-1 pr-4 font-medium text-gray-600 dark:text-gray-400" style="width: 30%;">Periode</th>
      <td class="py-1 text-gray-800 dark:text-white">
        {{ \Carbon\Carbon::parse($honor->periode)->translatedFormat('F Y') }}
      </td>
    </tr>
  </table>

  {{-- Tabel Rincian Penerimaan Honor --}}
  <h3 class="text-lg font-bold text-gray-800 dark:text-white">Rincian Penerimaan Honor:</h3>
  <table
    class="w-full mt-2 text-left border border-gray-300 border-collapse bg-gray-50 dark:bg-gray-900 dark:border-gray-600">
    <thead>
      <tr class="bg-gray-100 dark:bg-gray-700">
        <th class="px-4 py-2 font-semibold text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
          Nama Jenis Honor
        </th>
        <th
          class="px-4 py-2 font-semibold text-right text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
          Jumlah Bruto
        </th>
      </tr>
    </thead>
    <tbody>
      @foreach ($honor->detailSlipHonor as $detail)
        <tr>
          <td class="px-4 py-2 text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
            {{ $detail->nama_jenis_honor }}
          </td>
          <td class="px-4 py-2 text-right text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
            Rp{{ number_format($detail->jumlah_bruto, 0, ',', '.') }}
          </td>
        </tr>
      @endforeach
      <tr class="font-bold bg-gray-50 dark:bg-gray-700">
        <td class="px-4 py-2 text-gray-800 border border-gray-300 dark:text-gray-100 dark:border-gray-600">Total Honor
          Bruto</td>
        <td class="px-4 py-2 text-right text-gray-800 border border-gray-300 dark:text-gray-100 dark:border-gray-600">
          Rp{{ number_format($honor->total_honor_bruto, 0, ',', '.') }}
        </td>
      </tr>

    </tbody>
  </table>

  {{-- Tabel Rincian Potongan Honor --}}
  <h3 class="mt-6 text-lg font-bold text-gray-800 dark:text-white">Rincian Potongan Honor:</h3>
  <table
    class="w-full mt-2 text-left border border-gray-300 border-collapse bg-gray-50 dark:bg-gray-900 dark:border-gray-600">
    <thead>
      <tr class="bg-gray-100 dark:bg-gray-700">
        <th class="px-4 py-2 font-semibold text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
          Nama Potongan
        </th>
        <th
          class="px-4 py-2 font-semibold text-right text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
          Jumlah
        </th>
      </tr>
    </thead>
    <tbody>
      @forelse($honor->riwayatPotonganHonor as $potongan)
        <tr>
          <td class="px-4 py-2 text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
            {{ $potongan->nama_potongan }}
          </td>
          <td class="px-4 py-2 text-right text-gray-800 border border-gray-300 dark:text-white dark:border-gray-600">
            Rp{{ number_format($potongan->jumlah_potongan, 0, ',', '.') }}
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="2"
            class="px-4 py-2 text-center text-gray-500 border border-gray-300 dark:text-gray-400 dark:border-gray-600">
            Tidak ada rincian potongan.
          </td>
        </tr>
      @endforelse
      <tr class="font-bold bg-gray-50 dark:bg-gray-700">
        <td class="px-4 py-2 text-gray-800 border border-gray-300 dark:text-gray-100 dark:border-gray-600">Total
          Potongan Honor</td>
        <td class="px-4 py-2 text-right text-gray-800 border border-gray-300 dark:text-gray-100 dark:border-gray-600">
          Rp{{ number_format($honor->total_potongan_honor, 0, ',', '.') }}
        </td>
      </tr>

    </tbody>
  </table>

  {{-- Total Akhir --}}
  <div class="flex items-center justify-between p-4 mt-6 text-white rounded-lg bg-primary-500 dark:bg-primary-700">
    <span class="text-lg font-bold">HONOR DITERIMA (NETTO)</span>
    <span class="text-xl font-bold">Rp{{ number_format($honor->total_honor_netto, 0, ',', '.') }}</span>
  </div>
</div>
