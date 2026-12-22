<!DOCTYPE html>
<html lang="id">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Slip Insentif - {{ $insentif->pegawai->nama_lengkap }}</title>
  <style>
    body {
      font-family: 'Helvetica', 'Arial', sans-serif;
      font-size: 12px;
      color: #000;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    .main-table,
    .main-table td,
    .main-table th {
      border: 1px solid black;
    }

    .main-table td,
    .main-table th {
      padding: 5px 8px;
    }

    .kop-surat {
      margin-bottom: 15px;
    }

    .kop-surat td {
      vertical-align: middle;
    }

    .kop-surat .logo {
      width: 100px;
      text-align: left;
    }

    .kop-surat .logo img {
      width: 90px;
      height: auto;
    }

    .kop-surat .alamat {
      text-align: center;
    }

    .kop-surat .alamat h3,
    .kop-surat .alamat p {
      margin: 0;
    }

    .kop-surat .alamat h3 {
      font-size: 16px;
    }

    hr {
      border: 0;
      border-top: 2px solid black;
      margin-bottom: 10px;
    }

    .title {
      text-align: center;
      font-weight: bold;
      font-size: 14px;
      text-decoration: underline;
      margin-bottom: 20px;
    }

    .info-table td {
      padding: 2px 0;
      border: none;
    }

    .main-table .label {
      width: 40%;
    }

    .main-table .amount {
      text-align: right;
    }

    .total-row {
      font-weight: bold;
    }

    .terbilang {
      padding: 10px;
      border: 1px solid black;
      font-style: italic;
      margin-top: -1px;
    }

    /* --== CSS UNTUK DISCLAIMER (REFINED) ==-- */
    .disclaimer {
      clear: both;
      margin-top: 60px;
      padding: 15px 20px;
      border: 1px solid #e0e0e0;
      background-color: #fdfdfd;
      border-radius: 5px;
      font-size: 10px;
      color: #555555;
    }

    .disclaimer-title {
      font-weight: bold;
      font-size: 12px;
      text-align: center;
      margin-bottom: 10px;
      color: #000000;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .disclaimer ol {
      padding-left: 20px;
      margin: 0;
    }

    .disclaimer li {
      margin-bottom: 4px;
      line-height: 1.5;
      text-align: justify;
    }

    .disclaimer li:last-child {
      margin-bottom: 0;
    }
  </style>
</head>

<body>
  <table class="kop-surat">
    <tr>
      <td class="logo"><img src="{{ public_path('images/logo_rsi.png') }}" alt="Logo"></td>
      <td class="alamat">
        <h3>RUMAH SAKIT ISLAM "SULTAN HADLIRIN" JEPARA</h3>
        <p>Alamat: Jl. Raya Jepara - Bangsri KM.3, Jepara 59431</p>
        <p>Phone (0291) 597723 | Fax (0291) 4295554</p>
        <p>E-mail: rsi.sultanhadlirin@gmail.com | www.rsisultanhadliriin.com</p>
      </td>
    </tr>
  </table>
  <hr>
  <div class="title">SLIP INSENTIF PEGAWAI</div>

  <table style="width: 100%; margin-bottom: 15px;">
    <tr>
      <td style="width: 50%; vertical-align: top;">
        <table class="info-table">
          <tr>
            <td style="width: 25%;">NIP</td>
            <td>: {{ $insentif->pegawai->no_induk }}</td>
          </tr>
          <tr>
            <td>Nama</td>
            <td>: {{ $insentif->pegawai->nama_lengkap }}</td>
          </tr>
        </table>
      </td>
      <td style="width: 50%; vertical-align: top;">
        <table class="info-table">
          <tr>
            <td style="width: 25%;">Periode</td>
            <td>: {{ \Carbon\Carbon::parse($insentif->periode)->translatedFormat('F Y') }}</td>
          </tr>
          <tr>
            <td>Status</td>
            <td>: {{ $insentif->pegawai->status_pegawai_pdf->nama_status_pegawai }}</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <table class="main-table">
    <tr class="total-row">
      <td class="label">PENERIMAAN INSENTIF</td>
      <td class="amount">Rp. {{ number_format($insentif->jumlah_insentif_bruto, 0, ',', '.') }}</td>
    </tr>
    <tr>
      <td colspan="2">Potongan Insentif</td>
    </tr>

    @forelse($insentif->riwayatPotonganInsentif as $potongan)
      <tr>
        <td style="padding-left: 25px;">{{ $potongan->nama_potongan }}</td>
        <td class="amount">Rp. {{ number_format($potongan->jumlah_potongan, 0, ',', '.') }}</td>
      </tr>
    @empty
      <tr>
        <td style="padding-left: 25px; font-style: italic;">(Tidak ada potongan)</td>
        <td class="amount">Rp. 0</td>
      </tr>
    @endforelse

    <tr class="total-row">
      <td>Jumlah Potongan Insentif</td>
      <td class="amount">Rp. {{ number_format($insentif->total_potongan_insentif, 0, ',', '.') }}</td>
    </tr>
    <tr class="total-row">
      <td>INSENTIF DITERIMA (NETTO)</td>
      <td class="amount">Rp. {{ number_format($insentif->jumlah_insentif_netto, 0, ',', '.') }}</td>
    </tr>
  </table>

  <div class="terbilang">
    @php
      Config::set('terbilang.locale', 'id');
    @endphp
    Terbilang : ({{ ucfirst(Terbilang::make($insentif->jumlah_insentif_netto, ' rupiah')) }})
  </div>

  <table style="width: 100%; margin-top: 30px;">
    <tr>
      <td style="width: 70%;">
      </td>
      <td style="width: 30%; text-align: center;">
        <div>Jepara, {{ \Carbon\Carbon::parse($insentif->updated_at)->translatedFormat('d F Y') }}</div>
        <div>Bendahara,</div>
        @if ($qr_code_link)
          <img src="{{ $qr_code_link }}" alt="QR Code" style="width: 80px; height: 80px;">
        @endif
        <div style="font-weight: bold; text-decoration: underline;">{{ $namaBendahara }}</div>
      </td>
    </tr>
  </table>

  <div class="disclaimer">
    <div class="disclaimer-title">DISCLAIMER</div>
    <ol>
      <li>Slip Insentif ini adalah dokumen resmi yang diterbitkan oleh Rumah Sakit Islam "Sultan Hadirin" Jepara.</li>
      <li>Dalam keperluan pengajuan pinjaman dengan menggunakan slip insentif ini terdapat verifikasi dan validasi oleh
        pihak yang berwenang.</li>
      <li>Dokumen ini mengandung data pribadi pegawai yang bersifat rahasia dan sensitif, dilindungi oleh ketentuan
        hukum yang berlaku.</li>
      <li>Informasi ini hanya ditujukan untuk keperluan internal perusahaan dalam pengelolaan kepegawaian.</li>
    </ol>
  </div>
</body>

</html>
