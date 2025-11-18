<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            padding: 50px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 1150px; /* diperlebar sedikit */
            background: #ffffff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #3b3b7b;
            font-size: 26px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        thead tr {
            background: #5353c4;
            color: white;
        }

        th {
            padding: 12px 16px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: center;
        }

        tbody tr {
            background: #ffffff;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        tbody tr:hover {
            transform: scale(1.01);
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }

        td {
            padding: 14px 16px;
            font-size: 14px;
            text-align: center;
        }

        /* Tombol */
        .aksi {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .btn-edit,
        .btn-delete {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            border: none;
            cursor: pointer;
            transition: 0.25s;
            font-weight: 500;
        }

        .btn-edit {
            background: #00b894;
            color: white;
        }
        .btn-edit:hover { background: #019875; }

        .btn-delete {
            background: #e84343;
            color: white;
        }
        .btn-delete:hover { background: #d63031; }

    </style>
</head>

<body>

<div class="container">

    <h2>Data Barang</h2>

    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Kategori</th> <!-- DITAMBAHKAN -->
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($barang as $b)
            <tr>
                <td>{{ $b->nama_barang }}</td>
                <td>{{ $b->stok_barang }}</td>
                <td>Rp {{ number_format($b->harga_barang, 0, ',', '.') }}</td>

                <!-- KATEGORI BARU -->
                <td>{{ $b->kategori->nama_kategori }}</td>

                <td>
                    <div class="aksi">
                        <a href="{{ route('barang.edit', $b->id_barang) }}">
                            <button class="btn-edit">Edit</button>
                        </a>

                        <form action="{{ route('barang.destroy', $b->id_barang) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

</body>
</html>
