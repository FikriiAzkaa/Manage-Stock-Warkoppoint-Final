<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
            padding: 15px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #6F4E37;
            padding-bottom: 12px;
        }
        
        .header h1 {
            font-size: 22px;
            color: #6F4E37;
            margin-bottom: 3px;
        }
        
        .header h2 {
            font-size: 14px;
            color: #666;
            font-weight: normal;
        }
        
        .meta-info {
            margin-bottom: 15px;
            background: #f5f5f5;
            padding: 8px 12px;
            border-radius: 3px;
        }
        
        .meta-info p {
            margin-bottom: 4px;
            font-size: 11px;
            line-height: 1.3;
        }
        
        .summary {
            margin-bottom: 18px;
            padding: 12px;
            background: #f9f9f9;
            border-radius: 3px;
            border: 1px solid #e0e0e0;
        }
        
        .summary h3 {
            font-size: 13px;
            margin-bottom: 10px;
            color: #6F4E37;
            font-weight: bold;
        }
        
        .summary-grid {
            display: flex;
            gap: 15px;
        }
        
        .summary-item {
            flex: 1;
            text-align: center;
            padding: 8px;
            border-radius: 3px;
        }
        
        .summary-item.green {
            background: #d4edda;
            border: 1px solid #c3e6cb;
        }
        
        .summary-item.red {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
        }
        
        .summary-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 4px;
        }
        
        .summary-value {
            font-size: 20px;
            font-weight: bold;
        }
        
        .summary-count {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #6F4E37;
            margin: 20px 0 10px 0;
            padding-bottom: 6px;
            border-bottom: 2px solid #6F4E37;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table thead {
            background-color: #6F4E37;
            color: white;
        }
        
        table th {
            padding: 8px 6px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
        }
        
        table tbody tr {
            border-bottom: 1px solid #e0e0e0;
        }
        
        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        table td {
            padding: 7px 6px;
            font-size: 11px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .font-bold {
            font-weight: 600;
        }
        
        .text-green {
            color: #28a745;
            font-weight: 600;
        }
        
        .text-red {
            color: #dc3545;
            font-weight: 600;
        }
        
        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }
        
        .badge-sold {
            background-color: #007bff;
            color: white;
        }
        
        .badge-damaged {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-expired {
            background-color: #ffc107;
            color: #333;
        }
        
        .badge-other {
            background-color: #6c757d;
            color: white;
        }
        
        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        
        .empty-state {
            text-align: center;
            padding: 25px;
            color: #999;
            background: #f9f9f9;
            border-radius: 3px;
            margin-bottom: 12px;
            font-size: 11px;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 8px;">
            <img src="{{ public_path('assets/logo_warkop_point.jpg') }}" alt="Logo" style="width: 50px; height: 50px; object-fit: contain; border-radius: 6px;">
            <div style="text-align: left;">
                <h1 style="margin: 0;">WarkopPoint</h1>
                <h2 style="margin: 0;">Laporan Transaksi</h2>
            </div>
        </div>
    </div>
    
    <div class="meta-info">
        <p><strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
        <p><strong>Periode:</strong> {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</p>
    </div>
    
    <div class="summary">
        <h3>Ringkasan Transaksi</h3>
        <div class="summary-grid">
            <div class="summary-item green">
                <div class="summary-label">Total Stok Masuk</div>
                <div class="summary-value" style="color: #28a745;">{{ $stockIns->sum('quantity') }}</div>
                <div class="summary-count">{{ $stockIns->count() }} transaksi</div>
            </div>
            <div class="summary-item red">
                <div class="summary-label">Total Stok Keluar</div>
                <div class="summary-value" style="color: #dc3545;">{{ $stockOuts->sum('quantity') }}</div>
                <div class="summary-count">{{ $stockOuts->count() }} transaksi</div>
            </div>
        </div>
    </div>
    
    <!-- Stok Masuk -->
    <div class="section-title">📥 Stok Masuk</div>
    
    @if($stockIns->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 38%;">Produk</th>
                    <th style="width: 12%;" class="text-right">Jumlah</th>
                    <th style="width: 16%;" class="text-right">Harga Beli</th>
                    <th style="width: 16%;">User</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stockIns as $index => $stockIn)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $stockIn->date->format('d/m/Y') }}</td>
                    <td class="font-bold">{{ $stockIn->product->name }}</td>
                    <td class="text-right text-green">+{{ $stockIn->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($stockIn->purchase_price, 0, ',', '.') }}</td>
                    <td>{{ $stockIn->user->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p>Tidak ada transaksi stok masuk pada periode ini.</p>
        </div>
    @endif
    
    <!-- Stok Keluar -->
    <div class="section-title">📤 Stok Keluar</div>
    
    @if($stockOuts->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 11%;">Tanggal</th>
                    <th style="width: 32%;">Produk</th>
                    <th style="width: 11%;" class="text-right">Jumlah</th>
                    <th style="width: 13%;">Alasan</th>
                    <th style="width: 14%;" class="text-right">Total</th>
                    <th style="width: 13%;">User</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stockOuts as $index => $stockOut)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $stockOut->date->format('d/m/Y') }}</td>
                    <td class="font-bold">{{ $stockOut->product->name }}</td>
                    <td class="text-right text-red">-{{ $stockOut->quantity }}</td>
                    <td>
                        @if($stockOut->reason == 'sold')
                            <span class="badge badge-sold">Terjual</span>
                        @elseif($stockOut->reason == 'damaged')
                            <span class="badge badge-damaged">Rusak</span>
                        @elseif($stockOut->reason == 'expired')
                            <span class="badge badge-expired">Kadaluarsa</span>
                        @else
                            <span class="badge badge-other">Lainnya</span>
                        @endif
                    </td>
                    <td class="text-right">
                        @if($stockOut->reason == 'sold')
                            Rp {{ number_format($stockOut->sale_price * $stockOut->quantity, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $stockOut->user->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p>Tidak ada transaksi stok keluar pada periode ini.</p>
        </div>
    @endif
    
    <div class="footer">
        <p>© {{ date('Y') }} WarkopPoint - Sistem Manajemen Stok UMKM</p>
        <p>Dicetak pada {{ now()->format('d/m/Y H:i:s') }} WIB</p>
    </div>
</body>
</html>
