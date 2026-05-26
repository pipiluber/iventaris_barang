<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#f1f5f9;
            padding:40px;
        }

        .container{
            background:white;
            max-width:650px;
            margin:auto;
            padding:35px;
            border-radius:25px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        h1{
            text-align:center;
            color:#4f46e5;
            margin-bottom:30px;
            font-size:32px;
        }

        .form-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:#475569;
            font-weight:600;
        }

        input,
        select{
            width:100%;
            padding:15px;
            border:none;
            border-radius:14px;
            background:#f1f5f9;
            font-size:15px;
            outline:none;
        }

        input:focus,
        select:focus{
            border:2px solid #8b5cf6;
            background:white;
        }

        .total-box{
            background:#ede9fe;
            padding:18px;
            border-radius:16px;
            margin-bottom:25px;
        }

        .total-box h3{
            color:#6d28d9;
            margin-bottom:10px;
        }

        #total{
            background:white;
            font-size:20px;
            font-weight:bold;
            color:#4f46e5;
        }

        button{
            width:100%;
            padding:16px;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg,#4f46e5,#7c3aed);
            color:white;
            font-size:17px;
            cursor:pointer;
            transition:0.3s;
            font-weight:bold;
        }

        button:hover{
            transform:translateY(-3px);
            opacity:0.95;
        }

    </style>
</head>

<body>

<div class="container">

    <h1>📦 Tambah Barang</h1>

    <form action="/barang/tambah" method="POST">

        @csrf

        <div class="form-group">

            <label>Nama Barang</label>

            <input
                type="text"
                name="nama_barang"
                placeholder="Masukkan nama barang"
                required
            >

        </div>

        <div class="form-group">

            <label>Kode Barang</label>

            <input
                type="text"
                name="kode_barang"
                placeholder="Masukkan kode barang"
                required
            >

        </div>

        <div class="form-group">

            <label>Kondisi Barang</label>

            <select name="kondisi" required>

                <option value="Baik">
                    Baik
                </option>

                <option value="Rusak">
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
                placeholder="Masukkan stok"
                required
            >

        </div>

        <div class="form-group">

            <label>Kategori Barang</label>

            <select name="kategori" required>

                <option value="">
                    -- Pilih Kategori --
                </option>

                <option value="Elektronik">
                    Elektronik
                </option>

                <option value="ATK">
                    ATK
                </option>

                <option value="Furniture">
                    Furniture
                </option>

                <option value="Olahraga">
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
                placeholder="Masukkan harga"
                required
            >

        </div>

        <!-- TOTAL -->

        <div class="total-box">

            <h3>💰 Total Harga</h3>

            <input
                type="text"
                id="total"
                readonly
                placeholder="Total otomatis..."
            >

        </div>

        <button type="submit">

            Simpan Barang

        </button>

    </form>

</div>

<script>

    const stok =
    document.getElementById('stok');

    const harga =
    document.getElementById('harga');

    const total =
    document.getElementById('total');

    function hitungTotal(){

        let s = parseInt(stok.value) || 0;

        let h = parseInt(harga.value) || 0;

        total.value = "Rp " +
        (s * h).toLocaleString('id-ID');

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