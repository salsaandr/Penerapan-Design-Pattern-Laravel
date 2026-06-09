<!DOCTYPE html>
<html>
<head>
    <title>Visitor Result</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto py-10">

    <div
        class="bg-white p-6 rounded-xl shadow"
    >

        <h1
            class="text-2xl font-bold mb-4"
        >
            {{ strtoupper($action) }}
        </h1>

        @if(is_array($result))

            <pre>
{{ json_encode($result, JSON_PRETTY_PRINT) }}
            </pre>

        @else

            {!! $result !!}

        @endif

        <a
            href="/"
            class="inline-block mt-4 text-blue-600"
        >
            ← Back
        </a>

    </div>

</div>

</body>
</html>