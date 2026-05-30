<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#eef2ff;
            display:flex;
        }

        /*
        =========================
        SIDEBAR
        =========================
        */

        .sidebar{
            width:250px;
            height:100vh;
            background:#4f46e5;
            position:fixed;
            left:0;
            top:0;
            padding:30px 20px;
        }

        .logo{
            color:white;
            font-size:32px;
            font-weight:bold;
            margin-bottom:40px;
        }

        .menu{
            display:flex;
            flex-direction:column;
            gap:15px;
        }

        .menu a{
            color:white;
            text-decoration:none;
            padding:15px;
            border-radius:12px;
            transition:0.3s;
            font-size:17px;
        }

        .menu a:hover{
            background:rgba(255,255,255,0.15);
        }

        /*
        =========================
        CONTENT
        =========================
        */

        .content{
            margin-left:250px;
            width:100%;
            padding:35px;
        }

        .title{
            font-size:42px;
            color:#4f46e5;
            font-weight:bold;
        }

        .subtitle{
            color:#666;
            margin-top:8px;
            margin-bottom:35px;
            font-size:18px;
        }

        /*
        =========================
        TOP BAR
        =========================
        */

        .top-bar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            margin-bottom:25px;
        }

        .search-form{
            flex:1;
        }

        .search-form input{
            width:100%;
            padding:16px 20px;
            border:none;
            border-radius:15px;
            background:white;
            font-size:16px;
            outline:none;
            box-shadow:0 5px 10px rgba(0,0,0,0.05);
        }

        .btn-tambah{
            background:#4f46e5;
            color:white;
            text-decoration:none;
            padding:16px 24px;
            border-radius:15px;
            font-weight:bold;
            transition:0.3s;
            white-space:nowrap;
            font-size:16px;
        }

        .btn-tambah:hover{
            background:#4338ca;
            transform:translateY(-2px);
        }

        /*
        =========================
        TABLE
        =========================
        */

        .table-box{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,0.08);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#4f46e5;
            color:white;
        }

        th{
            padding:18px;
            font-size:16px;
            text-align:center;
        }

        td{
            padding:18px;
            text-align:center;
            font-size:15px;
            color:#333;
        }

        tbody tr{
            border-bottom:1px solid #eee;
            transition:0.2s;
        }

        tbody tr:hover{
            background:#f5f7ff;
        }

        /*
        =========================
        KONDISI
        =========================
        */

        .baik{
            background:#22c55e;
            color:white;
            padding:8px 16px;
            border-radius:20px;
            font-size:13px;
            font-weight:bold;
        }

        .rusak{
            background:#ef4444;
            color:white;
            padding:8px 16px;
            border-radius:20px;
            font-size:13px;
            font-weight:bold;
        }

        /*
        =========================
        BUTTON AKSI
        =========================
        */

        .aksi{
            display:flex;
            justify-content:center;
            align-items:center;
            gap:10px;
        }

        .btn-edit{
            background:#3b82f6;
            color:white;
            padding:10px 14px;
            border-radius:10px;
            text-decoration:none;
            font-size:14px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn-hapus{
            background:#ef4444;
            color:white;
            padding:10px 14px;
            border-radius:10px;
            text-decoration:none;
            font-size:14px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn-edit:hover{
            background:#2563eb;
            transform:scale(1.05);
        }

        .btn-hapus:hover{
            background:#dc2626;
            transform:scale(1.05);
        }

    </style>

</head>
<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            📦 Inventaris
        </div>

        <div class="menu">

            <a href="/dashboard">
                🏠 Dashboard
            </a>

            <a href="/barang">
                📦 Data Barang
            </a>

            <a href="/barang/tambah">
                ➕ Tambah Barang
            </a>

            <a href="/logout">
                🚪 Logout
            </a>

        </div>

    </div>

    <!-- CONTENT -->

    <div class="content">

        <div class="title">
            📦 Data Barang
        </div>

        <div class="subtitle">
            Semua data inventaris barang
        </div>

        <!-- SEARCH -->

        <div class="top-bar">

            <form action="/barang" method="GET" class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="🔍 Cari nama / kode barang..."
                    value="{{ $search ?? '' }}">

            </form>

            <a href="/barang/tambah" class="btn-tambah">
                ➕ Tambah Barang
            </a>

        </div>

        <!-- TABLE -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>
                        <th>Nama Barang</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Total Harga</th>
                        <th>Kondisi</th>
                        <th>Tanggal Masuk</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @foreach($barang as $item)

                    <tr>

                        <td>{{ $item->nama_barang }}</td>

                        <td>{{ $item->kode_barang }}</td>

                        <td>{{ $item->kategori }}</td>

                        <td>{{ $item->stok }}</td>
                        

                        <td>
                            Rp {{ number_format($item->harga,0,',','.') }}
                        </td>

                        <td>
                            Rp {{ number_format($item->total_harga,0,',','.') }}
                        </td>

                        <td>

                            @if($item->kondisi == 'Baik')

                                <span class="baik">
                                    Baik
                                </span>

                            @else

                                <span class="rusak">
                                    Rusak
                                </span>

                            @endif

                        </td>

                        <td>

                            <div class="aksi">

                            @if(session('role') == 'admin')

                                <a
                                href="/barang/edit/{{ $item->id }}"
                                class="btn-edit"
                                onclick="return confirm('Yakin mau edit barang ini?')">
                                    ✏️ Edit
                                </a>

                                <a
                                href="/barang/hapus/{{ $item->id }}"
                                class="btn-hapus"
                                onclick="return confirm('Yakin mau hapus barang ini?')">
                                    🗑️ Hapus
                                </a>

                            @else

                               

                            @endif

                            </div>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>