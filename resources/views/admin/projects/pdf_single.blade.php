<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Project</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #ddd;
            width: 25%;
        }

        img {
            width: 200px;
            height: auto;
        }
    </style>
</head>
<body>

    <h2>DETAIL PROJECT</h2>

    <table>
        <tr>
            <th>ID Project</th>
            <td>{{ $project->id }}</td>
        </tr>
        <tr>
            <th>Judul</th>
            <td>{{ $project->title }}</td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td>{{ $project->description }}</td>
        </tr>
        <tr>
            <th>Teknologi</th>
            <td>{{ $project->teknologi }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $project->status }}</td>
        </tr>
        <tr>
            <th>Gambar</th>
            <td>
                @if ($project->image && file_exists(public_path('images/' . $project->image)))
                    <img src="{{ public_path('images/' . $project->image) }}">
                @else
                    Tidak ada gambar
                @endif
            </td>
        </tr>
    </table>

</body>
</html>