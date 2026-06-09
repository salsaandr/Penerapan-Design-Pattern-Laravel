<!DOCTYPE html>
<html>
<head>
    <title>Document Report</title>

    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
        }

        h1 {
            text-align: center;
        }
    </style>
</head>
<body>

<h1>Document Report</h1>

<table>

    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>File Name</th>
            <th>Size (KB)</th>
        </tr>
    </thead>

    <tbody>

        @foreach($documents as $document)

        <tr>
            <td>{{ $document->id }}</td>

            <td>{{ $document->title }}</td>

            <td>{{ $document->file_name }}</td>

            <td>
                {{ round($document->file_size / 1024, 2) }}
            </td>
        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>