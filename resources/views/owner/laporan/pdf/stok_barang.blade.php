<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 10px;
            padding: 15px;
        }
        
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
            font-size: 9px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
            padding: 4px 3px;
            text-align: center;
            border: 1px solid #2c3e50;
        }
        td {
            padding: 3px;
            border: 1px solid #ccc;
            text-align: center;
        }
        td.text-left {
            text-align: left;
            padding-left: 5px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row td {
            background-color: #e8f0fe;
            font-weight: bold;
            border-top: 2px solid #2c3e50;
        }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
        .text-primary { color: #007bff; }
        .status-habis { background-color: #dc3545; color: white; padding: 1px 5px; border-radius: 2px; font-size: 8px; }
        .status-menipis { background-color: #ffc107; color: #333; padding: 1px 5px; border-radius: 2px; font-size: 8px; }
        .status-aman { background-color: #28a745; color: white; padding: 1px 5px; border-radius: 2px; font-size: 8px; }
        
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
            margin-top: 35px;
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
        <h1>Bengkel Maruli Motor</h1>
        <div class="alamat">Jl. M. Siregar No.220A</div>
        <div class="telepon">Telp. 081260042455 | Email: marulimotor@gmail.com</div>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul">Laporan Stok Barang</div>
    <div class="info-laporan">
        Periode: {{ \Carbon\Carbon::parse($dariTanggal)->format('d/m/Y') }} 
        - {{ \Carbon\Carbon::parse($sampaiTanggal)->format('d/m/Y') }}
        &nbsp;&nbsp;|&nbsp;&nbsp; Tanggal Cetak: {{ date('d/m/Y H:i:s') }}
    </div>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th width="20">No</th>
                <th width="70">Kode</th>
                <th>Nama Barang</th>
                <th width="70">Kategori</th>
                <th width="50">Stok Awal</th>
                <th width="45">Masuk</th>
                <th width="45">Keluar</th>
                <th width="50">Stok Akhir</th>
                <th width="50">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->kode_barang }}</td>
                <td class="text-left">{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $item->stok_awal }}</td>
                <td class="text-success">{{ $item->total_masuk }}</td>
                <td class="text-danger">{{ $item->total_keluar }}</td>
                <td class="text-primary">{{ $item->stok }}</td>
                <td>
                    @if($item->stok <= 0)
                        <span class="status-habis">Habis</span>
                    @elseif($item->stok <= $item->stok_minimum)
                        <span class="status-menipis">Menipis</span>
                    @else
                        <span class="status-aman">Aman</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center; padding:15px;">
                    <em>Belum ada data barang</em>
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($barang->count() > 0)
        <tfoot>
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">TOTAL</td>
                <td>{{ $barang->sum('stok_awal') }}</td>
                <td class="text-success">{{ $barang->sum('total_masuk') }}</td>
                <td class="text-danger">{{ $barang->sum('total_keluar') }}</td>
                <td class="text-primary">{{ $barang->sum('stok') }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div style="margin-top: 6px; font-size: 10px;">
        <span>Total Barang: <strong>{{ $barang->count() }}</strong> item</span>
        <span style="margin-left: 15px;">Stok Total: <strong>{{ $barang->sum('stok') }}</strong> unit</span>
    </div>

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