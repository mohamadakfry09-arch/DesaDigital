<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan - {{ $pengajuan->nomor_pengajuan }}</title>
    <style>
        @page {
            margin: 2cm 2.5cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.6;
            color: #1a1a1a;
            margin: 0;
            padding: 0;
            font-size: 13px;
        }
        .header {
            text-align: center;
            border-bottom: 4px double #000;
            margin-bottom: 25px;
            padding-bottom: 12px;
            position: relative;
        }
        .header .logo-area {
            display: inline-block;
            vertical-align: middle;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header h2 {
            margin: 2px 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header h3 {
            margin: 2px 0;
            font-size: 22px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 3px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 11px;
            font-style: italic;
            color: #444;
        }
        .content {
            margin: 15px 10px;
        }
        .title {
            text-align: center;
            margin-bottom: 25px;
        }
        .title h3 {
            margin: 0;
            text-decoration: underline;
            text-transform: uppercase;
            font-size: 16px;
            letter-spacing: 2px;
        }
        .title p {
            margin: 3px 0;
            font-size: 12px;
            color: #555;
        }
        .body-text {
            text-align: justify;
            margin-bottom: 15px;
            text-indent: 40px;
        }
        .data-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .data-table td {
            vertical-align: top;
            padding: 4px 0;
            font-size: 13px;
        }
        .label {
            width: 180px;
            font-weight: normal;
        }
        .colon {
            width: 15px;
            text-align: center;
        }
        .keterangan-box {
            background: #f5f5f5;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin: 15px 0;
            font-style: italic;
        }
        .footer-section {
            margin-top: 40px;
            width: 100%;
            overflow: hidden;
        }
        .footer-left {
            float: left;
            width: 45%;
            text-align: center;
            padding-top: 10px;
        }
        .footer-right {
            float: right;
            width: 45%;
            text-align: center;
        }
        .signature-space {
            height: 70px;
        }
        .qr-section {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px dashed #ccc;
            text-align: center;
        }
        .qr-section p {
            font-size: 9px;
            color: #888;
            margin: 3px 0;
        }
        .qr-code {
            display: inline-block;
            border: 2px solid #333;
            padding: 8px;
            background: white;
        }
        .qr-code img {
            width: 100px;
            height: 100px;
        }
        .watermark {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #aaa;
            padding: 5px;
        }
        .stamp {
            color: #1e40af;
            font-weight: bold;
            font-size: 11px;
            border: 2px solid #1e40af;
            border-radius: 50%;
            display: inline-block;
            width: 90px;
            height: 90px;
            line-height: 14px;
            text-align: center;
            padding-top: 22px;
            transform: rotate(-15deg);
            opacity: 0.7;
        }
    </style>
</head>
<body>
    @php
        $setting = \App\Models\PengaturanDesa::first();
    @endphp
    <div class="header">
        @if($setting && $setting->logo)
            <img src="{{ public_path('storage/' . $setting->logo) }}" style="position: absolute; left: 0; top: 0; width: 70px; height: 70px; object-fit: contain;">
        @endif
        <div style="margin-left: {{ ($setting && $setting->logo) ? '80px' : '0' }};">
            <h1>{{ $setting->nama_pemerintah ?? 'PEMERINTAH KABUPATEN ...' }}</h1>
            <h2>{{ $setting->nama_kecamatan ?? 'KECAMATAN ...' }}</h2>
            <h3>{{ $setting->nama_kantor ?? 'KANTOR KEPALA DESA ...' }}</h3>
            <p>{{ $setting->alamat ?? 'Alamat Desa ...' }} — Kode Pos {{ $setting->kode_pos ?? '...' }}</p>
            <p>Telp. {{ $setting->telepon ?? '...' }} | Email: {{ $setting->email ?? '...' }}</p>
        </div>
    </div>

    <div class="content">
        <div class="title">
            <h3>{{ $pengajuan->layanan->nama_layanan }}</h3>
            <p>Nomor: {{ $pengajuan->nomor_pengajuan }}</p>
        </div>

        <div class="body-text">
            Yang bertanda tangan di bawah ini, Kepala Desa Digital, Kecamatan Modern, Kabupaten Desa Digital, Provinsi Jawa Barat, dengan ini menerangkan bahwa:
        </div>

        <table class="data-table">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td class="colon">:</td>
                <td><strong>{{ strtoupper($pengajuan->warga->nama) }}</strong></td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td class="colon">:</td>
                <td>{{ $pengajuan->warga->nik }}</td>
            </tr>
            <tr>
                <td class="label">Tempat, Tanggal Lahir</td>
                <td class="colon">:</td>
                <td>{{ $pengajuan->warga->tempat_lahir ?? '-' }}, {{ $pengajuan->warga->tanggal_lahir ? $pengajuan->warga->tanggal_lahir->format('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="colon">:</td>
                <td>{{ $pengajuan->warga->jenis_kelamin ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Agama</td>
                <td class="colon">:</td>
                <td>{{ $pengajuan->warga->agama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Pekerjaan</td>
                <td class="colon">:</td>
                <td>{{ $pengajuan->warga->pekerjaan ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td class="colon">:</td>
                <td>{{ $pengajuan->data_pengajuan['alamat'] ?? $pengajuan->warga->alamat }}</td>
            </tr>
        </table>

        <div class="body-text">
            Adalah benar-benar warga Desa Digital yang berdomisili di alamat tersebut di atas. Yang bersangkutan bermaksud mengajukan <strong>{{ $pengajuan->layanan->nama_layanan }}</strong> dengan keterangan sebagai berikut:
        </div>

        <div class="keterangan-box">
            "{{ $pengajuan->keterangan }}"
        </div>

        <div class="body-text">
            Demikian surat keterangan ini dibuat dengan sebenar-benarnya, untuk dapat dipergunakan sebagaimana mestinya.
        </div>

        <div class="footer-section">
            <div class="footer-left">
                <p>Mengetahui,</p>
                <p><strong>Pemohon</strong></p>
                <div class="signature-space"></div>
                <p><strong><u>{{ strtoupper($pengajuan->warga->nama) }}</u></strong></p>
            </div>
            <div class="footer-right">
                <p>Desa Digital, {{ now()->translatedFormat('d F Y') }}</p>
                <p><strong>Kepala Desa Digital</strong></p>
                <div class="signature-space">
                    <div class="stamp">DESA<br>DIGITAL<br>✓</div>
                </div>
                <p><strong><u>BUDI SANTOSO, S.Kom</u></strong></p>
                <p style="font-size: 11px;">NIP. 19800101 200501 1 001</p>
            </div>
        </div>

        {{-- QR Code Section --}}
        <div class="qr-section">
            <div class="qr-code">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(url('/verifikasi-surat/' . $pengajuan->nomor_pengajuan)) }}" alt="QR Code Validasi">
            </div>
            <p><strong>Scan QR Code untuk validasi keaslian surat</strong></p>
            <p>Nomor Dokumen: {{ $pengajuan->nomor_pengajuan }} | Diterbitkan: {{ now()->format('d/m/Y H:i') }} WIB</p>
            <p>Dokumen ini sah dan dikeluarkan secara digital oleh Sistem Desa Digital.</p>
        </div>
    </div>

    <div class="watermark">
        Dokumen ini dicetak secara otomatis oleh Sistem Pelayanan Digital Desa — {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
