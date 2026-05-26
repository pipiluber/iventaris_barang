<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Edit Barang</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#f4f7fc;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            padding:30px;
        }

        .container{
            width:100%;
            max-width:650px;
            background:white;
            padding:35px;
            border-radius:25px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .title{
            text-align:center;
            margin-bottom:30px;
        }

        .title h1{
            color:#4f46e5;
            margin-bottom:10px;
        }

        .title p{
            color:#777;
            font-size:15px;
        }

        .form-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:#444;
            font-weight:600;
        }

        input,
        select{
            width:100%;
            padding:14px;
            border-radius:12px;
            border:1px solid #dcdcdc;
            font-size:15px;
            transition:0.3s;
        }

        input:focus,
        select:focus{
            outline:none;
            border-color:#7c3aed;
            box-shadow:0 0 10px rgba(124,58,237,0.2);
        }

        .total-box{
            background:#f3f0ff;
            padding:18px;
            border-radius:15px;
            text-align:center;
            margin-top:10px;
            margin-bottom:25px;
        }

        .total-box p{
            color:#666;
            margin-bottom:10px;
        }

        .total-box h2{
            color:#4f46e5;
            font-size:28px;
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            border-radius:15px;
            background:linear-gradient(
                90deg,
                #4f46e5,
                #7c3aed
            );

            color:white;
            font-size:17px;
            cursor:pointer;
            transition:0.3s;
            font-weight:bold;
        }

        button:hover{
            transform:translateY(-3px);
            box-shadow:0 10px 20px rgba(124,58,237,0.3);
        }

        .back{
            display:block;
            text-align:center;
            margin-top:20px;
            text-decoration:none;
            color:#666;
        }

        .back:hover{
            color:#4f46e5;
        }

    </style>
</head>

<body>

<div class="container animate__animated animate__fadeInUp">

    <div class="title">

        <h1>✏️ Edit Barang</h1>

        <p>
            Ubah data inventaris barang
        </p>

    </div>

    <form action="/barang/edit/{{ $barang->id }}"
    method="POST">

        @csrf

        <div class="form-group">

            <label>Nama Barang</label>

            <input
                type="text"
                name="nama_barang"
                value="{{ $barang->nama_barang }}"
                required>

        </div>

        <div class="form-group">

            <label>Kode Barang</label>

            <input
                type="text"
                name="kode_barang"
                value="{{ $barang->kode_barang }}"
                required>

        </div>

        <div class="form-group">

            <label>Kondisi Barang</label>

            <select name="kondisi" required>

                <option value="Baik"
                @if($barang->kondisi == 'Baik')
                    selected
                @endif>
                    Baik
                </option>

                <option value="Rusak"
                @if($barang->kondisi == 'Rusak')
                    selected
                @endif>
                    Rusak
                </option>

            </select>

        </div>

        <div class="form-group">

            <label>Stok Barang</label>

            <input
                type="number"
                name="stok"
                id="stok"
                value="{{ $barang->stok }}"
                required>

        </div>

        <div class="form-group">

            <label>Kategori Barang</label>

            <select name="kategori" required>

                <option value="">
                    -- Pilih Kategori --
                </option>

                <option value="Elektronik"
                @if($barang->kategori == 'Elektronik')
                    selected
                @endif>
                    Elektronik
                </option>

                <option value="ATK"
                @if($barang->kategori == 'ATK')
                    selected
                @endif>
                    ATK
                </option>

                <option value="Furniture"
                @if($barang->kategori == 'Furniture')
                    selected
                @endif>
                    Furniture
                </option>

                <option value="Olahraga"
                @if($barang->kategori == 'Olahraga')
                    selected
                @endif>
                    Olahraga
                </option>

            </select>

        </div>

        <div class="form-group">

            <label>Harga Per Barang</label>

            <input
                type="number"
                name="harga"
                id="harga"
                value="{{ $barang->harga }}"
                required>

        </div>

        <div class="total-box">

            <p>💰 Total Harga</p>

            <h2 id="totalHarga">

                Rp
                {{
                    number_format(
                        $barang->stok *
                        $barang->harga
                    )
                }}

            </h2>

        </div>

        <button type="submit">

            💾 Update Barang

        </button>

    </form>

    <a href="/barang" class="back">

        ← Kembali ke Data Barang

    </a>

</div>

<script>

    const stok =
    document.getElementById('stok');

    const harga =
    document.getElementById('harga');

    const total =
    document.getElementById('totalHarga');

    function hitungTotal(){

        let s = stok.value || 0;

        let h = harga.value || 0;

        let hasil = s * h;

        total.innerHTML =
            'Rp ' +
            hasil.toLocaleString('id-ID');

    }

    stok.addEventListener(
        'input',
        hitungTotal
    );

    harga.addEventListener(
        'input',
        hitungTotal
    );

</script>

</body>
</html> 