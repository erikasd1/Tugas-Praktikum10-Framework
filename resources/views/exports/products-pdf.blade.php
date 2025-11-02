<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rekap Mutasi Stock Bulanan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .header img {
            width: 100px;
            position: absolute;
            left: 20px;
            top: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }
        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
        .footer {
            margin-top: 30px;
            font-size: 18px;
        }
        .header-title {
            font-family: "Times New Roman", Times, serif;
            color: red;
            font-size: 25px;
            font-weight: bold;
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('nailongg.png') }}" alt="Logo">
        <h2>Loong Jaya Nusantara</h2>
        <h3 class="header-title">Rekap Mutasi Data Barang</h3>
        <p>Periode: {{ date('d/m/Y', strtotime($periode_mulai)) }} s/d {{ date('d/m/Y', strtotime($periode_selesai)) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Unit</th>
                <th>Category</th>
                <th>Description</th>
                <th>Stock</th>
                <th>Supplier</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->unit }}</td>
                <td>{{ $item->type }}</td>
                <td>{{ $item->information }}</td>
                <td>{{ $item->qty }}</td>
                <td>{{ $item->producer }}</td>
                <td>{{ $item->created_at }}</td>
                <td>{{ $item->updated_at }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p class="footer-note">
            *) Termasuk di dalamnya adalah data barang beserta satuan, kategori, deskripsi, jumlah stok, dan informasi pemasok.
        </p>

        <div style="display: flex; justify-content: flex-start; gap: 180px; margin-bottom: 40px; align-items: center;">
            <div style="min-width: 150px; text-align: center; padding: 5px 0; border-top: 1px solid #000; border-bottom: 1px solid #000;">
                Dilaksanakan Oleh,
            </div>
            <div style="min-width: 150px; text-align: center; padding: 5px 0; border-top: 1px solid #000; border-bottom: 1px solid #000;">
                Diketahui Oleh,
            </div>
        </div>

        <div style="display: flex; justify-content: flex-start; gap: 90px; margin-top: 5px;">
            <div style="text-align: center; min-width: 150px;">
                <img src="{{ public_path('ttd.jpeg') }}" alt="TTD Logistik"
                    style="width: 100px; height: auto; margin-top: -20px; margin-bottom: -5px;">
                <br>
                Logistik
            </div>
            <div style="text-align: center; min-width: 150px;">
                Kepala Depo
            </div>
            <div style="text-align: center; min-width: 150px;">
                Fin & ACC
            </div>
        </div>
    </div>
</body>
</html>