<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stock Opname</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 12px;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 {
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 2px;
        }
        .header .alamat {
            font-size: 13px;
            color: #555;
        }
        .header .telepon {
            font-size: 12px;
            color: #555;
        }
        
        .judul {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 15px 0 5px 0;
            letter-spacing: 1px;
        }
        .info-laporan {
            text-align: center;
            font-size: 12px;
            margin-bottom: 15px;
            color: #555;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
            padding: 8px 6px;
            text-align: center;
            border: 1px solid #2c3e50;
        }
        td {
            padding: 6px;
            border: 1px solid #ccc;
            text-align: center;
        }
        td.text-left {
            text-align: left;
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
        
        .footer {
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            font-size: 10px;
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
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Bengkel Maruli Motor</h1>
        <div class="alamat">Jl. M. Siregar No.220A</div>
        <div class="telepon">Telp. (061) 1234-5678 | Email: marulimotor@gmail.com</div>
    </div>

    <div class="judul">Laporan Stock Opname</div>
    <div class="info-laporan">
        Periode: {{ request('dari_tanggal') ? \Carbon\Carbon::parse(request('dari_tanggal'))->format('d/m/Y') : 'Semua' }} 
        - {{ request('sampai_tanggal') ? \Carbon\Carbon::parse(request('sampai_tanggal'))->format('d/m/Y') : 'Semua' }}
        <br>
        Tanggal Cetak: {{ date('d/m/Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="100">Tanggal</th>
                <th width="100">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="70">Stok Sistem</th>
                <th width="70">Stok Fisik</th>
                <th width="70">Selisih</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allData as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_opname)->format('d/m/Y') }}</td>
                <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                <td class="text-left">{{ $item->barang->nama_barang ?? '-' }}</td>
                <td>{{ $item->stok_sistem }}</td>
                <td>{{ $item->stok_fisik }}</td>
                <td class="{{ $item->selisih > 0 ? 'text-success' : ($item->selisih < 0 ? 'text-danger' : '') }}">
                    {{ $item->selisih > 0 ? '+' : '' }}{{ $item->selisih }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:20px;">
                    <em>Belum ada data stock opname</em>
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($allData->count() > 0)
        <tfoot>
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">TOTAL</td>
                <td>{{ $allData->sum('stok_sistem') }}</td>
                <td>{{ $allData->sum('stok_fisik') }}</td>
                <td>{{ $allData->sum('selisih') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="ttd">
        <div>Medan, {{ date('d/m/Y') }}</div>
        <div style="margin-top:5px;">Mengetahui,</div>
        <div style="margin-top:50px;">
            <u>______________________</u>
            <br>
            <span style="font-size:11px;">Pemilik Bengkel</span>
        </div>
    </div>

    <div class="footer clearfix">
        <span class="kiri">© {{ date('Y') }} Bengkel Maruli Motor</span>
        <span class="kanan">Halaman 1</span>
    </div>
</body>
</html>