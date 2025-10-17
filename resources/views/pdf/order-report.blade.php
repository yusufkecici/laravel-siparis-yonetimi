<!DOCTYPE html>
<html lang="tr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Sipariş Raporu</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .container { width: 100%; margin: 0 auto; }
        .header h1 { font-size: 20px; text-align: center; margin-bottom: 5px;}
        .header p { font-size: 12px; text-align: center; margin: 0; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        .items-table thead th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SİPARİŞ RAPORU</h1>
            <p>
                @if($request->filled('start_date') || $request->filled('end_date'))
                    Tarih Aralığı: {{ $request->filled('start_date') ? \Carbon\Carbon::parse($request->start_date)->format('d.m.Y') : '...' }} - {{ $request->filled('end_date') ? \Carbon\Carbon::parse($request->end_date)->format('d.m.Y') : '...' }}
                @else
                    Tüm Zamanlar
                @endif
            </p>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Sip. No</th>
                    <th>Şube</th>
                    <th>Tarih</th>
                    <th>Durum</th>
                    <th class="text-right">Tutar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->branch->name }}</td>
                    <td>{{ $order->created_at->format('d.m.Y') }}</td>
                    <td>{{ $order->status }}</td>
                    <td class="text-right">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Bu kriterlere uygun sipariş bulunamadı.</td>
                </tr>
                @endforelse
            </tbody>
            @if($orders->isNotEmpty())
            <tfoot>
                <tr class="font-bold">
                    <td colspan="4" class="text-right">TOPLAM TUTAR:</td>
                    <td class="text-right">{{ number_format($orders->sum('total_amount'), 2, ',', '.') }} ₺</td>
                </tr>
            </tfoot>
            @endif
        </table>

    </div>
</body>
</html>