<!DOCTYPE html>
<html>
<head>
    <title>Template Method Pattern</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-6">
        📄 Template Method Pattern
    </h1>

    <div class="bg-white p-6 rounded-xl shadow">

        <h2 class="text-xl font-semibold mb-4">
            Export Documents
        </h2>

        <div class="flex gap-3">

            <a
                href="/templatemethod/export/pdf"
                class="bg-red-500 text-white px-4 py-2 rounded"
            >
                Export PDF
            </a>

            <a
                href="/templatemethod/export/csv"
                class="bg-green-500 text-white px-4 py-2 rounded"
            >
                Export CSV
            </a>

            <a
                href="/templatemethod/export/excel"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Export Excel
            </a>

        </div>

    </div>

</div>

</body>
</html>