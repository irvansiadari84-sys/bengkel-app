<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 12px;
            padding: 15px;
        }
        
        /* UKURAN KERTAS LANDSCAPE */
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 2px;
        }
        .header .alamat {
            font-size: 12px;
            color: #555;
        }
        .header .telepon {
            font-size: 11px;
            color: #555;
        }
        
        .judul {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 10px 0 3px 0;
            letter-spacing: 1px;
        }
        .info-laporan {
            text-align: center;
            font-size: 11px;
            margin-bottom: 10px;
            color: #555;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 10px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
            padding: 5px 4px;
            text-align: center;
            border: 1px solid #2c3e50;
        }
        td {
            padding: 4px;
            border: 1px solid #ccc;
            text-align: center;
        }
        td.text-left {
            text-align: left;
            padding-left: 6px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row td {
            background-color: #e8f0fe;
            font-weight: bold;
            border-top: 2px solid #2c3e50;
        }
        
        .footer {
            margin-top: 15px;
            border-top: 1px solid #ccc;
            padding-top: 8px;
            font-size: 9px;
            color: #777;
            text-align: center;
        }
        .footer .kiri { float: left; }
        .footer .kanan { float: right; }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        
        .ttd {
            margin-top: 20px;
            text-align: right;
            font-size: 11px;
        }
        .ttd .tanda-tangan {
            margin-top: 40px;
        }
        .ttd .nama-ttd {
            font-weight: bold;
            margin-top: 2px;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <h1>Maruli Motor</h1>
        <div class="alamat">Jl. M. Siregar No.220A</div>
        <div class="telepon">Telp. 081260042455 | Email: marulimotor@gmail.com</div>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul">Laporan Barang Keluar</div>
    <div class="info-laporan">
        Periode: {{ request('dari_tanggal') ? \Carbon\Carbon::parse(request('dari_tanggal'))->format('d/m/Y') : 'Semua' }} 
        - {{ request('sampai_tanggal') ? \Carbon\Carbon::parse(request('sampai_tanggal'))->format('d/m/Y') : 'Semua' }}
        &nbsp;&nbsp;|&nbsp;&nbsp; Tanggal Cetak: {{ date('d/m/Y H:i:s') }}
    </div>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th width="90">Tanggal Keluar</th>
                <th width="90">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="50">Jumlah</th>
                <th width="100">Keterangan</th>
                <th width="70">User</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allData as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d/m/Y') }}</td>
                <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                <td class="text-left">{{ $item->barang->nama_barang ?? '-' }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td>{{ $item->user->username ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:15px;">
                    <em>Belum ada data barang keluar</em>
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($allData->count() > 0)
        <tfoot>
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">TOTAL</td>
                <td>{{ $allData->sum('jumlah') }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd">
        <div>Medan, {{ date('d/m/Y') }}</div>
        <div style="margin-top:3px;">Mengetahui,</div>
        <div class="tanda-tangan">
            <u>______________________</u>
            <br>
            <span class="nama-ttd">Mardianto Siadari</span>
            <br>
            <span style="font-size:10px;">Pemilik Bengkel</span>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer clearfix">
        <span class="kiri">© {{ date('Y') }} Bengkel Maruli Motor</span>
        <span class="kanan">Halaman 1</span>
    </div>
</body>
</html>