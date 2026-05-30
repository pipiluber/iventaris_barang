<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Dashboard Inventaris</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            padding:30px 20px;
            color:white;
            position:fixed;
        }

        .sidebar h2{
            margin-bottom:40px;
            text-align:center;
        }

        .menu a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px;
            border-radius:12px;
            margin-bottom:15px;
            transition:0.3s;
        }

        .menu a:hover{
            background:rgba(255,255,255,0.2);
        }

        /*
        =========================
        MAIN
        =========================
        */

        .main{
            margin-left:250px;
            width:100%;
            padding:30px;
        }

        .title{
            margin-bottom:30px;
        }

        .title h1{
            color:#4f46e5;
            margin-bottom:10px;
        }

        /*
        =========================
        CARD
        =========================
        */

        .cards{
            display:grid;
            grid-template-columns:
            repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .card h3{
            color:#666;
            margin-bottom:10px;
        }

      .card h1{
    color:#4f46e5;
    font-size:55px;
    font-weight:bold;
    margin-top:10px;
    line-height:1;
}
        /*
        =========================
        CHART
        =========================
        */

        .chart-box{
            display:grid;
            grid-template-columns:2fr 1fr;
            gap:20px;
            margin-bottom:30px;
        }

        .chart-card{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        /*
        =========================
        TABLE
        =========================
        */

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        table th{
            background:#4f46e5;
            color:white;
            padding:15px;
            text-align:left;
        }

        table td{
            padding:15px;
            border-bottom:1px solid #eee;
        }

        table tr:hover{
            background:#f5f3ff;
        }

    </style>
</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <h2>📦 Inventaris</h2>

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

    <!-- MAIN -->

    <div class="main">

        <div class="title">

            <h1>Dashboard Inventaris</h1>

            <p>
             Selamat datang {{ session('username') }}
di sistem inventaris barang
            </p>

        </div>

        <!-- CARD -->
@if(session('success'))

<div style="
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
">

    <h2 style="
        color:#4f46e5;
        margin-bottom:15px;
    ">
        🧾 Struk Barang
    </h2>

    <p>
        <b>Nama Barang:</b>
        {{ session('success')['nama_barang'] }}
    </p>

    <p>
        <b>Kode Barang:</b>
        {{ session('success')['kode_barang'] }}
    </p>

    <p>
        <b>Total Harga:</b>
        Rp {{ number_format(session('success')['total_harga'],0,',','.') }}
    </p>

    <button onclick="window.print()" style="
        margin-top:15px;
        background:#4f46e5;
        color:white;
        border:none;
        padding:12px 20px;
        border-radius:10px;
        cursor:pointer;
    ">
        🖨️ Print Struk
    </button>

</div>

@endif
        <div class="cards">

            <div class="card">

                <h3>Total Barang</h3>

                <h1>{{ $totalBarang }}</h1>

            </div>

            <div class="card">

                <h3>Total Stok</h3>

                <h1>{{ $totalStok }}</h1>

            </div>

            <div class="card">

                <h3>Barang Baik</h3>

                <h1>{{ $barangBaik }}</h1>

            </div>

            <div class="card">

                <h3>Barang Rusak</h3>

              <h1>{{ $barangRusak }}</h1>

            </div>

        </div>

        <!-- CHART -->

        <div class="chart-box">

            <div class="chart-card">

                <h2>
                    Grafik Barang
                </h2>

                <canvas id="barChart"></canvas>

            </div>

            <div class="chart-card">

                <h2>
                    Kondisi Barang
                </h2>

                <canvas id="donutChart"></canvas>

            </div>

        </div>

        <!-- TABLE -->

        <table>

            <thead>

                <tr>

                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>

                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>Laptop Asus</td>
                    <td>Elektronik</td>
                    <td>7</td>
                    <td>Baik</td>
                </tr>

                <tr>
                    <td>Mouse Gaming</td>
                    <td>Elektronik</td>
                    <td>10</td>
                    <td>Baik</td>
                </tr>

                <tr>
                    <td>Kursi</td>
                    <td>Furniture</td>
                    <td>2</td>
                    <td>Rusak</td>
                </tr>

            </tbody>

        </table>

    </div>

<script>

    /*
    =========================
    BAR CHART
    =========================
    */

    const barChart =
    document.getElementById('barChart');

    new Chart(barChart, {

        type:'bar',

        data:{

            labels:[
                'Elektronik',
                'ATK',
                'Furniture',
                'Olahraga'
            ],

            datasets:[{

                label:'Jumlah Barang',

                data:[
                    40,
                    25,
                    15,
                    10
                ],

                backgroundColor:[
                    '#4f46e5',
                    '#7c3aed',
                    '#06b6d4',
                    '#22c55e'
                ],

                borderRadius:10

            }]

        }

    });

    /*
    =========================
    DONUT CHART
    =========================
    */

    const donutChart =
    document.getElementById('donutChart');

    new Chart(donutChart, {

        type:'doughnut',

        data:{

            labels:[
                'Baik',
                'Rusak'
            ],

            datasets:[{

                data:[
                    100,
                    20
                ],

                backgroundColor:[
                    '#22c55e',
                    '#ef4444'
                ]

            }]

        }

    });

</script>

</body>
</html>