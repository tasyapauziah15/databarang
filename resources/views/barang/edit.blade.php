<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>

    <style>
        /* ===== GLOBAL ===== */
        body {
            font-family: 'Poppins', sans-serif;
            background: #eef1f7;
            padding: 60px;
            display: flex;
            justify-content: center;
        }

        /* ===== CARD FORM ===== */
        .form-card {
            width: 420px;
            background: #ffffff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            animation: fadeIn 0.5s ease;
        }

        /* Animasi masuk */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ===== TITLE ===== */
        h2 {
            text-align: center;
            color: #3b3b7b;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        /* ===== INPUT & LABEL ===== */
        label {
            font-weight: 600;
            color: #4b4b7c;
            margin-top: 10px;
            display: block;
        }

        input, textarea {
            width: 100%;
            margin-top: 6px;
            padding: 12px;
            border: 1px solid #cfd3e1;
            border-radius: 10px;
            background: #fafbff;
            font-size: 14px;
            transition: 0.2s ease-in-out;
        }

        input:focus, textarea:focus {
            border-color: #6a5acd;
            background: #ffffff;
            box-shadow: 0 0 5px rgba(106, 90, 205, 0.3);
            outline: none;
        }

        textarea {
            resize: none;
            height: 90px;
        }

        /* ===== BUTTON ===== */
        .btn-update {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #6a5acd;
            border: none;
            color: white;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.25s ease;
            font-weight: 600;
        }

        .btn-update:hover {
            background: #5b4ec2;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(106, 90, 205, 0.3);
        }

    </style>
</head>
<body>

<div class="form-card">

    <h2>Edit Barang</h2>

    <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}">

        <label>Deskripsi Barang</label>
        <textarea name="deskripsi_barang">{{ $barang->deskripsi_barang }}</textarea>

        <label>Stok Barang</label>
        <input type="number" name="stok_barang" value="{{ $barang->stok_barang }}">

        <label>Harga Barang</label>
        <input type="number" name="harga_barang" value="{{ $barang->harga_barang }}">

        <button type="submit" class="btn-update">Update Barang</button>
    </form>

</div>

</body>
</html>
