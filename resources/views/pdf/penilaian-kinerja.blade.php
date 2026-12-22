<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Lembar Penilaian Kinerja Staf</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 0;
      color: #333;
      font-size: 10pt;
    }

    .page-container {
      width: 100%;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      border: 1px solid black;
      padding: 4px 6px;
      text-align: left;
      vertical-align: top;
    }

    .header-green {
      background-color: #06923E !important;
      -webkit-print-color-adjust: exact;
      color: white;
      font-weight: bold;
      text-align: center !important;
    }

    .category-green {
      background-color: #06923E !important;
      -webkit-print-color-adjust: exact;
      color: white;
      font-weight: bold;
    }

    .text-center {
      text-align: center;
    }

    .text-right {
      text-align: right;
    }

    .font-bold {
      font-weight: bold;
    }

    .no-border {
      border: none !important;
    }

    .no-border td {
      border: none !important;
    }

    .disclaimer {
      margin-top: 2rem;
      padding-top: 1rem;
      border-top: 1px solid #ccc;
      font-size: 8pt;
      color: #666;
      text-align: justify;
    }

    .disclaimer h4 {
      font-size: 9pt;
      font-weight: bold;
      color: #333;
      margin-bottom: 0.5rem;
    }
  </style>
</head>

<body>

  <div class="page-container">
    <table class="no-border" style="margin-bottom: 1rem;">
      <tr>
        <td style="width: 20%;">
          <img src="{{ public_path('images/rsi_text.webp') }}" alt="Logo" style="height: 70px;">
        </td>
        <td class="header-green" style="font-size: 1.25rem; vertical-align: middle;">
          LEMBAR PENILAIAN KINERJA STAF
        </td>
      </tr>
    </table>

    <table style="margin-bottom: 1rem;">
      <tr>
        <td class="font-bold" style="width: 20%;">Nama</td>
        <td style="width: 30%;">{{ $record->pegawai->nama_lengkap ?? '' }}</td>
        <td class="font-bold" style="width: 20%;">Atasan Langsung</td>
        <td style="width: 30%;">{{ $record->penilai->nama_lengkap ?? '' }}</td>
      </tr>
      <tr>
        <td class="font-bold">NIK</td>
        <td>{{ $record->pegawai->no_induk ?? '' }}</td>
        <td class="font-bold">Periode Penilaian</td>
        <td>
          @php
            $bulanNames = [
                '01' => 'Januari',
                '02' => 'Februari',
                '03' => 'Maret',
                '04' => 'April',
                '05' => 'Mei',
                '06' => 'Juni',
                '07' => 'Juli',
                '08' => 'Agustus',
                '09' => 'September',
                '10' => 'Oktober',
                '11' => 'November',
                '12' => 'Desember',
            ];
            $periodeParts = explode('-', $record->periode);
            echo ($bulanNames[$periodeParts[1]] ?? '') . ' ' . ($periodeParts[0] ?? '');
          @endphp
        </td>
      </tr>
      <tr>
        <td class="font-bold">Jabatan</td>
        <td>{{ $record->pegawai->jabatan_pdf->nama_jabatan ?? '-' }}</td>
        <td></td>
        <td></td>
      </tr>
    </table>

    <table>
      <thead>
        <tr>
          <th style="width: 5%;" class="text-center">No</th>
          <th style="width: 35%;" class="text-center">Sasaran Kinerja</th>
          <th style="width: 10%;" class="text-center">Target</th>
          <th style="width: 20%;" class="text-center">Sumber Data</th>
          <th style="width: 15%;" class="text-center">Capaian</th>
          <th style="width: 15%;" class="text-center">Skor Akhir</th>
        </tr>
      </thead>
      <tbody>
        @php $categoryCounter = 0; @endphp
        @foreach ($detailsByCategory as $categoryId => $details)
          @php
            $category = $details->first()->item->master;
            $categoryCounter++;
            $itemCounter = 0;
            $totalCapaian = 0;
          @endphp
          <tr>
            <td class="font-bold text-center">
              {{ ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'][$categoryCounter - 1] }}</td>
            <td colspan="5" class="category-green">{{ strtoupper($category->nama_kinerja) }}
              ({{ $category->bobot }}%)</td>
          </tr>
          @foreach ($details as $detail)
            @php
              $itemCounter++;
              $totalCapaian += $detail->capaian;
            @endphp
            <tr>
              <td class="text-center">{{ $itemCounter }}</td>
              <td>{{ $detail->item->nama_item }}</td>
              <td class="text-center">{{ $detail->item->target ?? '100' }}%</td>
              <td>{{ $detail->sumber_data }}</td>
              <td class="text-center">{{ $detail->capaian }}%</td>
              <td class="text-center">{{ number_format($detail->skor_akhir, 2) }}%</td>
            </tr>
          @endforeach
          @php
            $rataRataCapaian = count($details) > 0 ? $totalCapaian / count($details) : 0;
            $jumlahNilaiBobot = ($rataRataCapaian / 100) * $category->bobot;
          @endphp
          <tr>
            <td colspan="4" class="text-right font-bold no-border">Rata-rata capaian kinerja</td>
            <td class="text-center font-bold">{{ number_format($rataRataCapaian, 0) }}%</td>
            <td></td>
          </tr>
          <tr>
            <td colspan="4" class="text-right font-bold no-border">Jumlah nilai berdasarkan bobot</td>
            <td></td>
            <td class="text-center font-bold">{{ number_format($jumlahNilaiBobot, 2) }}%</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <table class="no-border" style="margin-top: 1rem; vertical-align: top;">
      <tr>
        <td style="width: 50%; padding-right: 8px;">
          <table>
            <tr class="header-green">
              <th colspan="2">Kriteria Penilaian</th>
            </tr>
            <tr>
              <td class="font-bold">Deskripsi Penilaian</td>
              <td class="font-bold">Skor Akhir</td>
            </tr>
            <tr style="background-color: #E4004B !important; -webkit-print-color-adjust: exact;">
              <td>Kurang</td>
              <td> &lt; 60%</td>
            </tr>
            <tr style="background-color: #FCC61D !important; -webkit-print-color-adjust: exact;">
              <td>Sedang</td>
              <td> 60.1% - 79.99%</td>
            </tr>
            <tr style="background-color: #33A1E0 !important; -webkit-print-color-adjust: exact;">
              <td>Baik</td>
              <td> 80% - 90%</td>
            </tr>
            <tr style="background-color: #78C841 !important; -webkit-print-color-adjust: exact;">
              <td>Sangat Baik</td>
              <td> &gt; 90.1%</td>
            </tr>
          </table>
        </td>
        <td style="width: 50%; padding-left: 8px;">
          <table>
            <tr class="header-green">
              <th colspan="2">Rekap Nilai</th>
            </tr>
            @php $rekapTotal = 0; @endphp
            @foreach ($detailsByCategory as $categoryId => $details)
              @php
                $category = $details->first()->item->master;
                $totalCapaianRekap = 0;
                foreach ($details as $detail) {
                    $totalCapaianRekap += $detail->capaian;
                }
                $rataRataCapaianRekap = count($details) > 0 ? $totalCapaianRekap / count($details) : 0;
                $jumlahNilaiBobotRekap = ($rataRataCapaianRekap / 100) * $category->bobot;
                $rekapTotal += $jumlahNilaiBobotRekap;
              @endphp
              <tr>
                <td>{{ $loop->iteration }}. {{ $category->nama_kinerja }}</td>
                <td class="text-center">{{ number_format($jumlahNilaiBobotRekap, 2) }}%</td>
              </tr>
            @endforeach
            <tr class="category-green">
              <td class="font-bold">NILAI AKHIR</td>
              <td class="text-center font-bold">{{ number_format($rekapTotal, 2) }}%</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <table class="no-border" style="margin-top: 2rem;">
      <tr>
        <td class="text-center" style="width: 33.3%;">Karyawan yang dinilai</td>
        <td style="width: 33.3%;"></td>
        <td class="text-center" style="width: 33.3%;">Penilai</td>
      </tr>
      <tr>
        <td style="height: 80px;"></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td class="text-center">....................................................</td>
        <td></td>
        <td class="text-center">....................................................</td>
      </tr>
      <tr>
        <td class="text-center">{{ $record->pegawai->nama_lengkap ?? '' }}</td>
        <td></td>
        <td class="text-center">{{ $record->penilai->nama_lengkap ?? '' }}</td>
      </tr>
      <tr>
        <td colspan="3" style="height: 40px;"></td>
      </tr>
      <tr>
        <td></td>
        <td class="text-center">Mengetahui</td>
        <td></td>
      </tr>
      <tr>
        <td style="height: 80px; vertical-align: bottom;" class="text-center">
        </td>
        <td class="text-center">
          @if (isset($qr_code_base64) && $qr_code_base64)
            <img src="{{ $qr_code_base64 }}" alt="QR Code Verifikasi"
              style="width: 120px; height: 120px; margin-bottom: 10px; display: inline-block;">
          @endif
        </td>
        <td></td>
      </tr>
      <tr>
        <td></td>
        <td class="text-center">....................................................</td>
        <td></td>
      </tr>
      <tr>
        <td></td>
        <td class="text-center">{{ $record->mengetahui->nama_lengkap ?? 'KABAG/ KABID' }}</td>
        <td></td>
      </tr>
    </table>

    <div class="disclaimer">
      <h4>Pernyataan Penafian (Disclaimer)</h4>
      <p>
        Dokumen ini adalah dokumen penilaian kinerja dan harus diperlakukan sebagai informasi internal yang sangat
        rahasia. Dokumen ini digunakan sebagai alat untuk mengevaluasi kinerja staf dalam periode yang telah ditentukan
        dan hasilnya tidak bisa dianggap sebagai satu-satunya dasar untuk mengambil keputusan promosi, penyesuaian gaji,
        atau keputusan lain terkait kepegawaian. Segala keputusan tersebut akan mempertimbangkan berbagai faktor lain,
        termasuk kontribusi staf secara keseluruhan, target yang tercapai, ketersediaan posisi, kondisi finansial
        perusahaan, dan kebijakan yang berlaku.
      </p>
      <p style="margin-top: 0.5rem;">
        Harap diperhatikan bahwa dokumen penilaian ini bukanlah kontrak kerja atau janji yang mengikat secara hukum.
        Perusahaan berhak untuk mengubah atau merevisi proses dan kriteria penilaian ini kapan saja sesuai dengan
        kebijakan perusahaan. Dengan demikian, dokumen ini berfungsi sebagai panduan dan evaluasi, bukan sebagai jaminan
        akan hasil atau status kerja di masa depan.
      </p>
    </div>

  </div>

</body>

</html>
