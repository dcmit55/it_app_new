<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Daftar Aset</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #aaa;
        }

        th,
        td {
            padding: 6px;
            text-align: left;
            vertical-align: middle;
        }

        thead {
            background-color: #f0f0f0;
        }

        .foto {
            width: 60px;
            height: 60px;
            object-fit: cover;
            display: block;
        }
    </style>
</head>

<body>

    <h2>Daftar Aset</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Pemilik</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $index => $asset)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $asset->nama }}</td>
                <td>{{ $asset->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $asset->lokasi }}</td>
                <td>{{ $asset->kondisi }}</td>
                <td>{{ $asset->pemilikUser->name ?? '-' }}</td>
                <td>
                    @if($asset->foto)
                    <img src="{{ public_path('storage/' . $asset->foto) }}" alt="Foto" class="foto">
                    @else
                    -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>