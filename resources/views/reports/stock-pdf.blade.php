<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Produk</title>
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
        
        .status-badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }
        
        .status-empty {
            background-color: #fee;
            color: #c00;
        }
        
        .status-low {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-normal {
            background-color: #d4edda;
            color: #155724;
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
        
        .text-red {
            color: #c00;
        }
        
        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        
        .summary {
            margin-bottom: 18px;
            background: #f9f9f9;
            padding: 12px;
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
            padding: 6px;
            background: white;
            border-radius: 3px;
        }
        
        .summary-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 3px;
        }
        
        .summary-value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        
        .empty-state {
            text-align: center;
            padding: 25px;
            color: #999;
            background: #f9f9f9;
            border-radius: 3px;
            margin: 15px 0;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 8px;">
            <img src="{{ public_path('assets/logo_warkop_point.jpg') }}" alt="Logo" style="width: 50px; height: 50px; object-fit: contain; border-radius: 6px;">
            <div style="text-align: left;">
                <h1 style="margin: 0;">WarkopPoint</h1>
                <h2 style="margin: 0;">Laporan Stok Produk</h2>
            </div>
        </div>
    </div>
    
    <div class="meta-info">
        <p><strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
        @if(request('category_id'))
            <p><strong>Filter Kategori:</strong> {{ $categories->find(request('category_id'))->name ?? 'Semua' }}</p>
        @endif
        @if(request('stock_status'))
            <p><strong>Filter Status:</strong> 
                @if(request('stock_status') == 'low')
                    Stok Menipis
                @elseif(request('stock_status') == 'normal')
                    Stok Normal
                @else
                    Semua Status
                @endif
            </p>
        @endif
    </div>
    
    <div class="summary">
        <h3>Ringkasan Stok</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-label">Total Produk</div>
                <div class="summary-value">{{ $products->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Stok Habis</div>
                <div class="summary-value" style="color: #c00;">{{ $products->filter(fn($p) => $p->current_stock == 0)->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Stok Menipis</div>
                <div class="summary-value" style="color: #856404;">{{ $products->filter(fn($p) => $p->isLowStock() && $p->current_stock > 0)->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Stok Normal</div>
                <div class="summary-value" style="color: #155724;">{{ $products->filter(fn($p) => !$p->isLowStock() && $p->current_stock > 0)->count() }}</div>
            </div>
        </div>
    </div>
    
    @if($products->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 9%;">SKU</th>
                    <th style="width: 20%;">Produk</th>
                    <th style="width: 12%;">Kategori</th>
                    <th style="width: 11%;" class="text-right">Stok</th>
                    <th style="width: 9%;" class="text-right">Min</th>
                    <th style="width: 13%;" class="text-right">Harga Beli</th>
                    <th style="width: 13%;" class="text-right">Harga Jual</th>
                    <th style="width: 8%;" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $product->sku }}</td>
                    <td class="font-bold">{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td class="text-right {{ $product->isLowStock() ? 'text-red font-bold' : '' }}">
                        {{ $product->current_stock }} {{ $product->unit }}
                    </td>
                    <td class="text-right">{{ $product->min_stock }} {{ $product->unit }}</td>
                    <td class="text-right">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($product->current_stock == 0)
                            <span class="status-badge status-empty">Habis</span>
                        @elseif($product->isLowStock())
                            <span class="status-badge status-low">Menipis</span>
                        @else
                            <span class="status-badge status-normal">Normal</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p>Tidak ada data stok.</p>
        </div>
    @endif
    
    <div class="footer">
        <p>© {{ date('Y') }} WarkopPoint - Sistem Manajemen Stok UMKM</p>
        <p>Dicetak pada {{ now()->format('d/m/Y H:i:s') }} WIB</p>
    </div>
</body>
</html>
