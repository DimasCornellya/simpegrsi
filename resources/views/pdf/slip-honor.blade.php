<!DOCTYPE html>
<html lang="id">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Slip Honor - {{ $slip->pegawai->nama_lengkap }}</title>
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
      /* To connect with the table above */
    }

    .signature {
      margin-top: 30px;
      width: 300px;
      /* Adjust width as needed */
      float: right;
      text-align: center;
    }

    .signature .date-location {
      margin-bottom: 5px;
    }

    .signature .title-signer {
      margin-bottom: 5;
      /* Space for signature */
    }

    .signature .name-signer {
      font-weight: bold;
      text-decoration: underline;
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
      <td class="logo">
        {{-- Pastikan path ke logo Anda benar --}}
        <img src="{{ public_path('images/logo_rsi.png') }}" alt="Logo">
      </td>
      <td class="alamat">
        <h3>RUMAH SAKIT ISLAM "SULTAN HADLIRIN" JEPARA</h3>
        <p>Alamat: Jl. Raya Jepara - Bangsri KM.3, Jepara 59431</p>
        <p>Phone (0291) 597723 | Fax (0291) 4295554</p>
        <p>E-mail: rsi.sultanhadlirin@gmail.com | www.rsisultanhadliriin.com</p>
      </td>
    </tr>
  </table>
  <hr>
  <div class="title">SLIP HONOR PEGAWAI</div>
  <table style="width: 100%; margin-bottom: 15px;"> </table>

  <table style="width: 100%; margin-bottom: 15px;">
    <tr>
      <td style="width: 50%; vertical-align: top;">
        <table class="info-table">
          <tr>
            <td style="width: 25%;">NIP</td>
            <td>: {{ $slip->pegawai->no_induk }}</td>
          </tr>
          <tr>
            <td>Nama</td>
            <td>: {{ $slip->pegawai->nama_lengkap }}</td>
          </tr>
        </table>
      </td>
      <td style="width: 50%; vertical-align: top;">
        <table class="info-table">
            <tr>
            <td style="width: 25%;">Periode</td>
            <td>: {{ \Carbon\Carbon::parse($slip->periode)->translatedFormat('F Y') }}</td>
          </tr>
          <tr>
            <td>Status</td>
            <td>: {{ $slip->pegawai->status_pegawai_pdf->nama_status_pegawai }}</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <table class="main-table">
    <tr class="total-row">
      <td class="label">PENERIMAAN HONOR</td>
      <td class="amount"></td>
    </tr>
    @foreach ($slip->detailSlipHonor as $detail)
      <tr>
        <td style="padding-left: 25px;">{{ $detail->nama_jenis_honor }}</td>
        <td class="amount">Rp. {{ number_format($detail->jumlah_bruto, 0, ',', '.') }}</td>
      </tr>
    @endforeach
    <tr class="total-row">
      <td>TOTAL HONOR BRUTO</td>
      <td class="amount">Rp. {{ number_format($slip->total_honor_bruto, 0, ',', '.') }}</td>
    </tr>
    <tr class="total-row">
      <td class="label">POTONGAN HONOR</td>
      <td class="amount"></td>
    </tr>
    @forelse($slip->riwayatPotonganHonor as $potongan)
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
      <td>Jumlah Potongan Honor</td>
      <td class="amount">Rp. {{ number_format($slip->total_potongan_honor, 0, ',', '.') }}</td>
    </tr>
    <tr class="total-row">
      <td>HONOR DITERIMA (NETTO)</td>
      <td class="amount">Rp. {{ number_format($slip->total_honor_netto, 0, ',', '.') }}</td>
    </tr>
  </table>

  <div class="terbilang">
    @php Config::set('terbilang.locale', 'id'); @endphp
    Terbilang : ({{ ucfirst(Terbilang::make($slip->total_honor_netto, ' rupiah')) }})
  </div>

  <div class="signature">
    <div class="date-location">Jepara, {{ now()->translatedFormat('d F Y') }}</div>
    <div class="title-signer">Bendahara,</div>
    <img src="{{ $qr_code_link }}" alt="QR Code" style="width: 100px; height: 100px; margin-bottom: 10px;">
    <div class="name-signer">{{ $namaBendahara }}</div>
  </div>

  <div class="disclaimer">
    <div class="disclaimer-title">DISCLAIMER</div>
    <ol>
      <li>Slip Honor ini adalah dokumen resmi yang diterbitkan oleh Rumah Sakit Islam "Sultan Hadirin" Jepara.</li>
      <li>Dalam keperluan pengajuan pinjaman dengan menggunakan slip honor ini terdapat verifikasi dan validasi oleh
        pihak yang berwenang.</li>
      <li>Dokumen ini mengandung data pribadi pegawai yang bersifat rahasia dan sensitif, dilindungi oleh ketentuan
        hukum yang berlaku.</li>
      <li>Informasi ini hanya ditujukan untuk keperluan internal perusahaan dalam pengelolaan kepegawaian.</li>
    </ol>
  </div>
</body>

</html>
