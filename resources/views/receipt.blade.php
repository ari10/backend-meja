<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
        }
        .center {
            text-align: center;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        .flex {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>

<div class="center">
    <h3>WARUNG KITA SEMUA</h3>
    <p>No Pesanan #{{ $order->id }}</p>
</div>

<div class="line"></div>

<!-- INFO -->
<p>Kasir : {{ $order->user->name ?? '-' }}</p>
<p>Meja  : {{ $order->table_id }}</p>
<p>Waktu : {{ $order->created_at->format('d-m-Y H:i') }}</p>

<div class="line"></div>

<!-- ITEMS -->
@foreach($items as $item)
<div class="flex">
    <span>{{ $item['name'] }} x{{ $item['qty'] }}</span>
    <span>Rp {{ $item['total'] }}</span>
</div>
@endforeach

<div class="line"></div>

<!-- TOTAL -->
<div class="flex">
    <strong>Total</strong>
    <strong>Rp {{ $order->total }}</strong>
</div>

<div class="line"></div>

<p class="center">Terima Kasih Sudah Datang,<br> Kami harapkan tidak bosen datantg kesini </p>

</body>
</html>