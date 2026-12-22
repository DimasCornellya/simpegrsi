<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Slip THR - {{ $thr->pegawai->nama_lengkap }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #000; }
        table { width: 100%; border-collapse: collapse; }
        .main-table, .main-table td, .main-table th { border: 1px solid black; }
        .main-table td, .main-table th { padding: 5px 8px; }
        .kop-surat { margin-bottom: 15px; } .kop-surat td { vertical-align: middle; }
        .kop-surat .logo { width: 100px; text-align: left; } .kop-surat .logo img { width: 90px; height: auto; }
        .kop-surat .alamat { text-align: center; } .kop-surat .alamat h3, .kop-surat .alamat p { margin: 0; }
        .kop-surat .alamat h3 { font-size: 16px; } hr { border: 0; border-top: 2px solid black; margin-bottom: 10px; }
        .title { text-align: center; font-weight: bold; font-size: 14px; text-decoration: underline; margin-bottom: 20px; }
        .info-table td { padding: 2px 0; border: none; } .main-table .label { width: 40%; }
        .main-table .amount { text-align: right; } .total-row { font-weight: bold; }
        .terbilang { padding: 10px; border: 1px solid black; font-style: italic; margin-top: -1px; }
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
    <div class="title">SLIP TUNJANGAN HARI RAYA (THR)</div>
    <table style="width: 100%; margin-bottom: 15px;">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <table class="info-table">
                    <tr><td style="width: 25%;">NIP</td><td>: {{ $thr->pegawai->no_induk }}</td></tr>
                    <tr><td>Nama</td><td>: {{ $thr->pegawai->nama_lengkap }}</td></tr>
                </table>
            </td>
            <td style="width: 50%; vertical-align: top;">
                 <table class="info-table">
                    <tr><td style="width: 25%;">Periode</td><td>: Tahun {{ $thr->periode_tahun }}</td></tr>
                    <tr><td>Status</td><td>: {{ $insentif->pegawai->status_pegawai_pdf->nama_status_pegawai }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="main-table">
        <tr class="total-row">
            <td class="label">TUNJANGAN HARI RAYA (THR) DITERIMA</td>
            <td class="amount">Rp. {{ number_format($thr->jumlah_thr, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="terbilang">
        @php Config::set('terbilang.locale', 'id'); @endphp
        Terbilang : ({{ ucfirst(Terbilang::make($thr->jumlah_thr, ' rupiah')) }})
    </div>

    <table style="width: 100%; margin-top: 30px;">
        <tr>
            <td style="width: 70%;">
            </td>
            <td style="width: 30%; text-align: center;">
                <div>Jepara, {{ \Carbon\Carbon::parse($thr->updated_at)->translatedFormat('d F Y') }}</div>
                <div>Bendahara,</div>
                @if($qr_code_link)
                    <img src="{{ $qr_code_link }}" alt="QR Code" style="width: 80px; height: 80px;">
                @endif
                <div style="font-weight: bold; text-decoration: underline;">{{ $namaBendahara }}</div>
            </td>
        </tr>
    </table>
</body>
</html>