<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pegawai</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 14px;
    }

    .container {
      width: 100%;
      margin: auto;
      padding: 20px;
    }

    .header {
      text-align: center;
      margin-bottom: 20px;
    }

    .foto {
      text-align: center;
      margin-bottom: 15px;
    }

    .foto img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 2px solid black;
      object-fit: cover;
      /* Menjaga rasio foto */
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    th,
    td {
      border: 1px solid black;
      padding: 8px;
      text-align: left;
      vertical-align: top;
      /* Merapikan posisi teks */
    }

    th {
      background-color: #f2f2f2;
      width: 30%;
      /* Memberi lebar tetap untuk header kolom */
    }

    .section-title {
      font-size: 16px;
      font-weight: bold;
      margin-top: 20px;
      margin-bottom: 10px;
      border-bottom: 2px solid black;
      padding-bottom: 5px;
    }

    /* --== CSS UNTUK DISCLAIMER ==-- */
    .disclaimer {
      margin-top: 40px;
      padding: 15px;
      border: 1px solid #dddddd;
      background-color: #f9f9f9;
      border-radius: 8px;
      font-size: 12px;
      color: #444444;
    }

    .disclaimer-title {
      font-weight: bold;
      font-size: 14px;
      text-align: center;
      margin-bottom: 15px;
      color: #000000;
    }

    .disclaimer ol {
      padding-left: 20px;
      /* Atur indentasi daftar */
      margin: 0;
    }

    .disclaimer li {
      margin-bottom: 10px;
      /* Jarak antar poin */
      line-height: 1.5;
    }

    .disclaimer li:last-child {
      margin-bottom: 0;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <img src="{{ public_path('images/simpeg_rsi.png') }}" alt="Logo RSI"
        style="width: 130px; height: auto; display: block; margin: 0 auto;">
      <h2>Data Pegawai RSI Sultan Hadlirin</h2>
    </div>

    <div class="foto">
      <img src="{{ public_path($pegawai->pasfoto ? 'storage/' . $pegawai->pasfoto : 'images/default_avatar.png') }}"
        alt="Foto Pegawai">
    </div>

    <div class="section-title">Data Pribadi</div>
    <table>
      <tr>
        <th>Nomor Induk Pegawai</th>
        <td>{{ $pegawai->no_induk ?? '-' }}</td>
      </tr>
      <tr>
        <th>NIK</th>
        <td>{{ $pegawai->nik ?? '-' }}</td>
      </tr>
      <tr>
        <th>Nama Lengkap</th>
        <td>{{ $pegawai->nama_lengkap ?? '-' }}</td>
      </tr>
      <tr>
        <th>Tempat, Tanggal Lahir</th>
        <td>{{ $pegawai->kab_lahir ?? '-' }},
          {{ $pegawai->tgl_lahir ? \Carbon\Carbon::parse($pegawai->tgl_lahir)->format('d F Y') : '-' }}</td>
      </tr>
      <tr>
        <th>Jenis Kelamin</th>
        <td>{{ $pegawai->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
      </tr>
      <tr>
        <th>Agama</th>
        {{-- Menggunakan relasi 'agamaPilihan' sesuai resource --}}
        <td>{{ optional($pegawai->agama_pdf)->nama_agama ?? '-' }}</td>
      </tr>
      <tr>
        <th>Status Pernikahan</th>
        <td>
          @php
            $statusPernikahan = [
                'M' => 'Menikah',
                'BM' => 'Belum Menikah',
                'JD' => 'Janda/Duda',
            ];
          @endphp
          {{ $statusPernikahan[$pegawai->status_pernikahan] ?? '-' }}
        </td>
      </tr>
      <tr>
        <th>NPWP</th>
        <td>{{ $pegawai->npwp ?? '-' }}</td>
      </tr>
      <tr>
        <th>Jenjang Pendidikan</th>
        {{-- Menambahkan data dari relasi 'jenjangPendidikan' --}}
        <td>{{ optional($pegawai->jenjangPendidikan)->nama_jenjang_pendidikan ?? '-' }}</td>
      </tr>
      <tr>
        <th>Pendidikan Terakhir</th>
        <td>{{ $pegawai->pend_terakhir ?? '-' }}</td>
      </tr>
    </table>

    <div class="section-title">Kontak & Identitas</div>
    <table>
      <tr>
        <th>Alamat</th>
        <td>{{ $pegawai->alamat ?? '-' }}</td>
      </tr>
      {{-- Menambahkan detail alamat dari relasi --}}
      <tr>
        <th>Desa/Kelurahan</th>
        <td>{{ optional($pegawai->village_pdf)->name ?? '-' }}</td>
      </tr>
      <tr>
        <th>Kecamatan</th>
        <td>{{ optional($pegawai->district_pdf)->name ?? '-' }}</td>
      </tr>
      <tr>
        <th>Kabupaten/Kota</th>
        <td>{{ optional($pegawai->regency_pdf)->name ?? '-' }}</td>
      </tr>
      <tr>
        <th>Provinsi</th>
        <td>{{ optional($pegawai->province_pdf)->name ?? '-' }}</td>
      </tr>
      <tr>
        <th>Kode Pos</th>
        <td>{{ $pegawai->kode_pos ?? '-' }}</td>
      </tr>
      <tr>
        <th>Telepon</th>
        <td>{{ $pegawai->telepon ?? '-' }}</td>
      </tr>
      <tr>
        <th>Email</th>
        <td>{{ $pegawai->email ?? '-' }}</td>
      </tr>
    </table>

    <div class="section-title">Data Kepegawaian</div>
    <table>
      <tr>
        <th>Profesi</th>
        {{-- Menambahkan data dari relasi 'profesi' --}}
        <td>{{ optional($pegawai->profesi_pdf)->nama_profesi ?? '-' }}</td>
      </tr>
      <tr>
        <th>Jabatan</th>
        {{-- Menggunakan relasi 'jabatan' sesuai resource --}}
        <td>{{ optional($pegawai->jabatan_pdf)->nama_jabatan ?? '-' }}</td>
      </tr>
      <tr>
        <th>Status Pegawai</th>
        {{-- Menggunakan relasi 'statusPegawai' sesuai resource --}}
        <td>{{ optional($pegawai->status_pegawai_pdf)->nama_status_pegawai ?? '-' }}</td>
      </tr>
      <tr>
        <th>Ruangan</th>
        {{-- Menggunakan relasi 'ruangan' sesuai resource --}}
        <td>{{ optional($pegawai->ruangan_pdf)->nama_ruangan ?? '-' }}</td>
      </tr>
      <tr>
        <th>TMT</th>
        <td>{{ $pegawai->tmt ? \Carbon\Carbon::parse($pegawai->tmt)->format('d F Y') : '-' }}</td>
      </tr>
      <tr>
        <th>Tanggal Kenaikan Terakhir</th>
        {{-- Menambahkan data tgl_kenaikan --}}
        <td>{{ $pegawai->tgl_kenaikan ? \Carbon\Carbon::parse($pegawai->tgl_kenaikan)->format('d F Y') : '-' }}</td>
      </tr>
    </table>

    <h3 class="section-title">Riwayat Pendidikan</h3>
    <table>
      <thead>
        <tr>
          <th>Jenjang</th>
          <th>Jurusan</th>
          <th>Lembaga Pendidikan</th>
          <th>Tahun Lulus</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pegawai->riwayat_pendidikan as $pendidikan)
          <tr>
            <td>{{ $pendidikan->jenjang }}</td>
            <td>{{ $pendidikan->jurusan }}</td>
            <td>{{ $pendidikan->lembaga }}</td>
            <td>{{ $pendidikan->tahun_lulus }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" style="text-align: center;">Tidak ada riwayat pendidikan</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <h3 class="section-title">Riwayat Diklat</h3>
    <table>
      <thead>
        <tr>
          <th>Nama Diklat</th>
          <th>Penyelenggara</th>
          <th>Tahun Diklat</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pegawai->riwayat_diklat as $diklat)
          <tr>
            <td>{{ $diklat->nama_diklat }}</td>
            <td>{{ $diklat->penyelenggara }}</td>
            <td>{{ $diklat->tahun_diklat }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="3" style="text-align: center;">Tidak ada riwayat diklat</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <h3 class="section-title">Riwayat Pernikahan</h3>
    <table>
      <thead>
        <tr>
          <th>Nama Lengkap</th>
          <th>Tempat, Tanggal Lahir</th>
          <th>Pekerjaan</th>
          <th>Tanggal Menikah</th>
          <th>Pendidikan Terakhir</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pegawai->riwayat_pernikahan as $pernikahan)
          <tr>
            <td>{{ $pernikahan->nama_lengkap }}</td>
            <td>{{ $pernikahan->kab_lahir }},
              {{ \Carbon\Carbon::parse($pernikahan->tgl_lahir)->format('d F Y') }}</td>
            <td>{{ $pernikahan->pekerjaan }}</td>
            <td>{{ \Carbon\Carbon::parse($pernikahan->tgl_menikah)->format('d F Y') }}</td>
            <td>{{ $pernikahan->pendidikan_terakhir }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align: center;">Tidak ada riwayat pernikahan</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <h3 class="section-title">Riwayat Anak</h3>
    <table>
      <thead>
        <tr>
          <th>Nama Anak</th>
          <th>Jenis Kelamin</th>
          <th>Tempat, Tanggal Lahir</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pegawai->riwayat_anak as $anak)
          <tr>
            <td>{{ $anak->nama_anak }}</td>
            <td>{{ $anak->jk_anak == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            <td>{{ $anak->kab_lahir }}, {{ \Carbon\Carbon::parse($anak->tgl_lahir)->format('d F Y') }}</td>
            <td>{{ $anak->status }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" style="text-align: center;">Tidak ada riwayat anak</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="disclaimer">
      <div class="disclaimer-title">DISCLAIMER</div>
      <ol>
        <li>Dokumen ini mengandung data pribadi pegawai yang bersifat rahasia dan sensitif, dilindungi oleh ketentuan
          hukum yang berlaku.</li>
        <li>Informasi ini hanya ditujukan untuk keperluan internal perusahaan dalam pengelolaan kepegawaian.</li>
        <li>Dilarang keras untuk menyebarluaskan, mereproduksi, atau menggunakan data ini tanpa izin tertulis dari pihak
          yang berwenang.</li>
        <li>Perusahaan berkomitmen untuk menjaga kerahasiaan dan keamanan data ini. Apabila terdapat ketidaksesuaian
          atau perubahan data, mohon segera informasikan kepada <strong>SUBBAG. SDM & Diklat</strong> untuk pembaruan.
        </li>
      </ol>
    </div>
  </div>
</body>

</html>
