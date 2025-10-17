<!DOCTYPE html>
<html lang="tr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Sipariş #{{ $order->id }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        .container { width: 100%; margin: 0 auto; padding: 20px; }
        h1, h2, h3 { margin: 0; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 24px; color: #000; }
        .details-table { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        .details-table td { padding: 8px; border: 1px solid #eee; }
        .details-table .label { font-weight: bold; background-color: #f9f9f9; width: 150px; }
        .items-table { width: 100%; border-collapse: collapse; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .items-table thead th { background-color: #f2f2f2; font-weight: bold; }
        .items-table .text-center { text-align: center; }
        .items-table .text-right { text-align: right; }
        .summary { margin-top: 30px; width: 50%; float: right; }
        .summary table { width: 100%; }
        .summary td { padding: 8px; }
        .summary .total { font-weight: bold; font-size: 16px; }
        .custom-label { color: orange; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SİPARİŞ FORMU</h1>
        </div>

        <table class="details-table">
            <tr>
                <td class="label">Sipariş No:</td>
                <td>#{{ $order->id }}</td>
                <td class="label">Şube Adı:</td>
                <td>{{ $order->branch->name }}</td>
            </tr>
            <tr>
                <td class="label">Sipariş Tarihi:</td>
                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td class="label">Sipariş Durumu:</td>
                <td class="font-bold">{{ $order->status }}</td>
            </tr>
            <tr>
                <td class="label">Adres:</td>
                <td colspan="3">{{ $order->branch->address }}</td>
            </tr>
        </table>

        <h3 style="margin-bottom: 15px;">Sipariş İçeriği</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Ürün Adı</th>
                    <th class="text-center">Birim Fiyat</th>
                    <th class="text-center">Adet</th>
                    <th class="text-right">Ara Toplam</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orderItems as $item)
                <tr @if($item->custom_product_name) style="background-color: #fff8e1;" @endif>
                    <td>
                        {{ $item->display_name }}<br>
                        @if($item->custom_product_name)
                            <span class="custom-label">ÖZEL TALEP</span>
                        @elseif($item->sku)
                            <small>SKU: {{ $item->sku }}</small>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($item->price, 2, ',', '.') }} ₺</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price * $item->quantity, 2, ',', '.') }} ₺</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <table>
                <tr>
                    <td>Ara Toplam:</td>
                    <td class="text-right">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</td>
                </tr>
                <tr class="total">
                    <td>GENEL TOPLAM:</td>
                    <td class="text-right">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</td>
                </tr>
            </table>
        </div>

    </div>
</body>
</html>
