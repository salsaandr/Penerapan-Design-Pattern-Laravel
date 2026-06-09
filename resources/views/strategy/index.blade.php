<!DOCTYPE html>
<html>
<head>
    <title>Strategy Pattern Export</title>

    <style>
        body {
            font-family: Arial;
            padding: 30px;
            background: #f4f6f8;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 15px;
        }

        .option {
            margin: 10px 0;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            border: none;
            background: #111827;
            color: white;
            border-radius: 10px;
            cursor: pointer;
        }

        .result {
            margin-top: 15px;
            padding: 10px;
            background: #e5e7eb;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="card">

    <h2>Choose Export Format</h2>

    <form method="POST" action="/strategy/export">
        @csrf

        <div class="option">
            <input type="radio" name="format" value="pdf" required> PDF
        </div>

        <div class="option">
            <input type="radio" name="format" value="excel"> Excel
        </div>

        <div class="option">
            <input type="radio" name="format" value="csv"> CSV
        </div>

        <button type="submit">Export</button>
    </form>

    @if(session('result'))
        <div class="result">
            {{ session('result') }}
        </div>
    @endif

</div>

</body>
</html>