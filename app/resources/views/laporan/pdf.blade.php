<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekomendasi Supplier TOPSIS - {{ $jenisIkan->nama_ikan }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1E293B;
            margin: 24px;
        }
        .header {
            border-bottom: 2px solid #0F2A44;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header-title {
            font-size: 16px;
            font-weight: bold;
            color: #0F2A44;
            margin: 0 0 4px 0;
        }
        .header-sub {
            font-size: 11px;
            color: #475569;
            margin: 0;
        }
        .meta {
            margin-bottom: 14px;
        }
        .meta td {
            padding: 3px 6px 3px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.data th, table.data td {
            border: 1px solid #CBD5E1;
            padding: 6px 8px;
        }
        table.data th {
            background-color: #0F2A44;
            color: #FFFFFF;
            text-align: left;
        }
        table.data tr.rank-1 {
            background-color: #FEF3C7;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .bobot-box {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            padding: 8px 10px;
            margin-bottom: 20px;
            font-size: 10px;
        }
        .signature {
            width: 240px;
            margin-left: auto;
            text-align: center;
            margin-top: 24px;
        }
        .signature-space {
            height: 55px;
        }
    </style>
</head>
<body>
@php
    use App\Support\FormatHelper;
    $terbaik = $hasilList->firstWhere('peringkat', 1) ?? $hasilList->first();
@endphp

<div class="header">
    <div class="header-title">LAPORAN HASIL REKOMENDASI SUPPLIER TERBAIK (METODE TOPSIS)</div>
    <p class="header-sub">Rumah Cue Pasar Kebayoran Lama, Jakarta Selatan</p>
</div>

<table class="meta">
    <tr>
        <td style="width: 140px;"><strong>Jenis Ikan Baku</strong></td>
        <td>: {{ $jenisIkan->kode_ikan }} - {{ $jenisIkan->nama_ikan }}</td>
    </tr>
    <tr>
        <td><strong>Periode Penilaian</strong></td>
        <td>: {{ $periode }}</td>
    </tr>
    <tr>
        <td><strong>Tanggal Perhitungan</strong></td>
        <td>: {{ FormatHelper::tanggal($tanggalHitung) }}</td>
    </tr>
</table>

@if ($terbaik && $terbaik->supplier)
    <div class="bobot-box" style="background-color: #FEF3C7; border-color: #F59E0B; margin-bottom: 12px;">
        <div style="font-size: 11px; margin-bottom: 4px;">
            <strong>Rekomendasi Supplier Terbaik (#1): {{ $terbaik->supplier->kode_supplier }} - {{ $terbaik->supplier->nama_supplier }}</strong>
            (Preferensi Vi: {{ FormatHelper::angka($terbaik->nilai_preferensi) }})
        </div>
        <div>
            <strong>Alamat:</strong> {{ $terbaik->supplier->alamat ?? '-' }}
            &nbsp;|&nbsp;
            <strong>No. Telepon:</strong> {{ $terbaik->supplier->no_telepon ?? '-' }}
        </div>
    </div>
@endif

<table class="data">
    <thead>
        <tr>
            <th class="text-center" style="width: 65px;">Peringkat</th>
            <th style="width: 60px;">Kode</th>
            <th>Nama Supplier</th>
            <th class="text-right" style="width: 80px;">Di+</th>
            <th class="text-right" style="width: 80px;">Di-</th>
            <th class="text-right" style="width: 95px;">Preferensi (Vi)</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($hasilList as $row)
            <tr class="{{ $row->peringkat === 1 ? 'rank-1' : '' }}">
                <td class="text-center">{{ $row->peringkat }}</td>
                <td>{{ $row->supplier->kode_supplier ?? '-' }}</td>
                <td>{{ $row->supplier->nama_supplier ?? '-' }}</td>
                <td class="text-right">{{ FormatHelper::angka($row->d_plus) }}</td>
                <td class="text-right">{{ FormatHelper::angka($row->d_minus) }}</td>
                <td class="text-right">{{ FormatHelper::angka($row->nilai_preferensi) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@if (! empty($bobotSnapshot))
    <div class="bobot-box">
        <strong>Snapshot Bobot Kriteria:</strong>
        @foreach ($bobotSnapshot as $kode => $info)
            {{ $kode }} ({{ ucfirst($info['tipe'] ?? 'benefit') }}): {{ FormatHelper::angka($info['bobot_normalisasi'] ?? 0) }}@if (! $loop->last) | @endif
        @endforeach
    </div>
@endif

<div class="signature">
    <div>Jakarta Selatan, {{ FormatHelper::tanggal(now()) }}</div>
    <div>Mengetahui, Pemilik Rumah Cue</div>
    <div class="signature-space"></div>
    <div><strong>( _______________________ )</strong></div>
</div>

</body>
</html>
