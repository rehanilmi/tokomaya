<!DOCTYPE html>
<html>
<head>
    <title>Struk</title>
    <style>
        body {
            font-family: monospace;
            width: 300px;
            margin: auto;
        }
        .text-center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
    </style>
</head>
<body onload="window.print()">

<div class="text-center">
    <h3>TOKO MAYA</h3>
    <small>Struk Penjualan</small>
</div>

<div class="line"></div>

<p>No: {{ $sale->invoice_number }}</p>
<p>{{ $sale->created_at }}</p>

<div class="line"></div>

@foreach($sale->items as $item)
<div>
    {{ $item->product->name }}<br>
    {{ $item->qty }} x {{ number_format($item->price) }}
    = {{ number_format($item->subtotal) }}
</div>
@endforeach

<div class="line"></div>

<p>Total : {{ number_format($sale->total_price) }}</p>
<p>Bayar : {{ number_format($sale->paid_amount) }}</p>
<p>Kembali : {{ number_format($sale->change_amount) }}</p>

<div class="line"></div>

<div class="text-center">
    Terima kasih 🙏
</div>

</body>
</html>
