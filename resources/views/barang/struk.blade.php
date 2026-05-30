<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Barang</title>

    <style>

        body{
            background:#f3f4f6;
            font-family:Arial;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .struk{
            width:350px;
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            color:#4f46e5;
            margin-bottom:25px;
        }

        .item{
            margin-bottom:15px;
            font-size:16px;
        }

        .total{
            margin-top:20px;
            padding-top:15px;
            border-top:2px dashed #999;
            font-size:18px;
            font-weight:bold;
        }

        .success{
            margin-top:20px;
            background:#22c55e;
            color:white;
            text-align:center;
            padding:12px;
            border-radius:10px;
            font-weight:bold;
        }

        .btn{
            width:100%;
            margin-top:15px;
            background:#4f46e5;
            color:white;
            padding:12px;
            border:none;
            border-radius:10px;
            font-size:16px;
            cursor:pointer;
            text-decoration:none;
            display:block;
            text-align:center;
        }

    </style>

</head>
<body>

<div class="struk">

    <h2>🧾 STRUK BARANG</h2>

    <div class="item">
        <b>Nama Barang:</b>
        {{ $barang->nama_barang }}
    </div>

    <div class="item">
        <b>Kode Barang:</b>
        {{ $barang->kode_barang }}
    </div>

    <div class="item">
        <b>Kategori:</b>
        {{ $barang->kategori }}
    </div>

    <div class="item">
        <b>Stok:</b>
        {{ $barang->stok }}
    </div>

    <div class="item">
        <b>Harga:</b>
        Rp {{ number_format($barang->harga,0,',','.') }}
    </div>

    <div class="total">
        Total:
        Rp {{ number_format($barang->total_harga,0,',','.') }}
    </div>

    <div class="success">
        ✅ Barang Berhasil Ditambahkan
    </div>

    <button onclick="window.print()" class="btn">
        🖨️ Print Struk
    </button>

    <a href="/barang" class="btn">
        ← Kembali
    </a>

</div>

</body>
</html>