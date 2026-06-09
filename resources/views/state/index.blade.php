<!DOCTYPE html>
<html>
<head>
    <title>Food Order Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .btn-add {
            background: #4f46e5;
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 15px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
            margin-bottom: 10px;
        }

        .pending { background: #f59e0b; }
        .diproses { background: #3b82f6; }
        .dikirim { background: #8b5cf6; }
        .selesai { background: #10b981; }

        .btn-next {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 10px;
            background: #111827;
            color: white;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-next:hover {
            opacity: 0.85;
            transform: scale(1.02);
        }

        .empty {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>

<div class="top-bar">
    <h1>🍔 Food Order Dashboard</h1>

    <a href="/state/create" class="btn-add">
        + Tambah Order
    </a>
</div>

@if($orders->count() == 0)
    <div class="empty">
        Belum ada order 😴
    </div>
@else

<div class="grid">

@foreach($orders as $order)
    <div class="card">

        <div class="name">
            {{ $order->customer_name }}
        </div>

        <div class="status {{ $order->status }}">
            {{ strtoupper($order->status) }}
        </div>

        <form method="POST" action="/state/next/{{ $order->id }}">
            @csrf
            <button type="submit" class="btn-next">
                Next Status →
            </button>
        </form>

    </div>
@endforeach

</div>

@endif

</body>
</html>