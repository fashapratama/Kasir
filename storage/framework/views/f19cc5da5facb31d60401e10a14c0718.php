<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cetak Laporan Transaksi</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
            margin: 2rem;
            color: #333;
        }

        h1 {
            font-weight: 600;
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 0.5rem;
        }

        h2 {
            font-weight: 600;
            font-size: 1.25rem;
            margin-top: 2.5rem;
            margin-bottom: 0.75rem;
            color: #1e40af;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-bottom: 1.5rem;
            background-color: white;
            box-shadow: 0 3px 10px rgb(0 0 0 / 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        thead tr {
            background: linear-gradient(90deg, #3b82f6, #6366f1);
            color: white;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
        }

        thead th, tbody td {
            padding: 0.9rem 1.2rem;
        }

        tbody tr {
            background: white;
        }

        tbody tr:hover {
            background-color: #e0e7ff;
        }

        tbody td.center {
            text-align: center;
        }

        tbody td.right {
            text-align: right;
        }

        tfoot td {
            padding: 0.9rem 1.2rem;
            font-weight: bold;
            color: #1e3a8a;
            background-color: #f0f9ff;
        }

        #print-button, #back-button {
            display: inline-block;
            margin-right: 1rem;
            margin-bottom: 2rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        #print-button {
            background-color: #2563eb;
            color: white;
        }

        #print-button:hover {
            background-color: #1e40af;
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.6);
        }

        #back-button {
            background-color: #4b5563;
            color: white;
        }

        #back-button:hover {
            background-color: #1f2937;
            box-shadow: 0 8px 20px rgba(31, 41, 55, 0.6);
        }

        .total-semua {
            text-align: right;
            font-size: 1.3rem;
            font-weight: bold;
            color: #047857;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 2px dashed #9ca3af;
        }

        @media print {
            #print-button, #back-button {
                display: none;
            }

            body {
                margin: 1rem;
                background: white;
            }

            table {
                box-shadow: none;
                border-radius: 0;
                border-spacing: 0;
            }

            tbody tr:hover {
                background-color: transparent;
                cursor: default;
            }
        }
    </style>
</head>
<body>
    <h1>Laporan Transaksi</h1>

    <a href="<?php echo e(route('dashboard')); ?>" id="back-button">← Kembali ke Halaman Awal</a>
    <button id="print-button" onclick="window.print()">🖨️ Cetak Halaman Ini</button>

    <?php
        $grandTotal = 0;
    ?>

    <?php $__currentLoopData = $laporanPerTanggal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tanggal => $transaksis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $totalTanggal = $transaksis->sum('total');
            $grandTotal += $totalTanggal;
        ?>

        <h2><?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th class="center">Jumlah</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($transaksi->produk->nama); ?></td>
                    <td class="center"><?php echo e($transaksi->jumlah); ?></td>
                    <td class="right">Rp <?php echo e(number_format($transaksi->total, 0, ',', '.')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="right">Total Hari Ini:</td>
                    <td class="right">Rp <?php echo e(number_format($totalTanggal, 0, ',', '.')); ?></td>
                </tr>
            </tfoot>
        </table>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="total-semua">
        💰 Total Semua Transaksi: Rp <?php echo e(number_format($grandTotal, 0, ',', '.')); ?>

    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/laporan/cetak.blade.php ENDPATH**/ ?>