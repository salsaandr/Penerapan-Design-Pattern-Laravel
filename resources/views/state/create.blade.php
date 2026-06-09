<!DOCTYPE html>
<html>
<head>
    <title>Tambah Order</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 20px;
            font-size: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 20px;
            outline: none;
        }

        input:focus {
            border-color: #4f46e5;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #4f46e5;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #555;
            text-decoration: none;
        }

        .back:hover {
            color: black;
        }

        .title {
            margin-bottom: 20px;
        }

        .hint {
            font-size: 12px;
            color: #888;
            margin-top: -15px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card">

        <h1 class="title">🍔 Tambah Food Order</h1>

        <form method="POST" action="/state/store">
            @csrf

            <label>Nama Customer</label>
            <input type="text" name="customer_name" placeholder="contoh: Budi Santoso" required>

            <div class="hint">
                Status awal otomatis: <b>Pending</b>
            </div>

            <button type="submit" class="btn">
                Simpan Order →
            </button>
        </form>

        <a href="/state" class="back">← Kembali ke Dashboard</a>

    </div>

</div>

</body>
</html>