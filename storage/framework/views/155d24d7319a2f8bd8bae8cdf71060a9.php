

<?php $__env->startSection('title', 'Laporan Transaksi'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8 max-w-7xl mx-auto space-y-10">
    <div class="bg-white rounded-3xl shadow-2xl ring-1 ring-gray-200 p-10">
        <h1 class="text-5xl font-extrabold text-gray-900 mb-8 tracking-tight flex items-center gap-3 select-none">
            <span class="text-blue-600">📊</span> Laporan Transaksi
        </h1>

        <a href="<?php echo e(route('laporan.cetak')); ?>" target="_blank"
            class="inline-block mb-10 px-8 py-3 bg-blue-600 text-white rounded-xl font-semibold shadow-md
                   hover:bg-blue-700 hover:shadow-lg transition duration-300 ease-in-out select-none">
            🖨️ Cetak Laporan
        </a>

        <?php
            $grandTotal = 0;
        ?>

        <div class="space-y-14">
            <?php $__currentLoopData = $laporanPerTanggal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tanggal => $transaksis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $totalTanggal = $transaksis->sum('total');
                    $grandTotal += $totalTanggal;
                ?>

                <section>
                    <h2 class="text-2xl font-semibold text-blue-700 mb-5 border-l-4 border-blue-600 pl-4 tracking-wide select-none">
                        <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')); ?>

                    </h2>

                    <div class="overflow-x-auto rounded-2xl shadow-lg border border-gray-200">
                        <table class="min-w-full text-gray-800">
                            <thead class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white uppercase text-sm tracking-wide select-none">
                                <tr>
                                    <th class="py-4 px-8 text-left font-semibold">Nama Produk</th>
                                    <th class="py-4 px-6 text-center font-semibold">Jumlah</th>
                                    <th class="py-4 px-8 text-center font-semibold">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-base">
                                <?php $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-blue-50 transition-colors duration-200 cursor-default">
                                        <td class="py-4 px-8 font-medium"><?php echo e($transaksi->produk->nama); ?></td>
                                        <td class="py-4 px-6 text-center"><?php echo e($transaksi->jumlah); ?></td>
                                        <td class="py-4 px-8 text-center text-green-600 font-semibold">
                                            Rp <?php echo e(number_format($transaksi->total, 0, ',', '.')); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50 font-bold border-t border-blue-200">
                                    <td colspan="2" class="py-4 px-8 text-right text-blue-900">Total Hari Ini:</td>
                                    <td class="py-4 px-8 text-center text-green-700">
                                        Rp <?php echo e(number_format($totalTanggal, 0, ',', '.')); ?>

                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="text-right border-t pt-8 mt-12 border-blue-400">
                <h3 class="text-2xl font-bold text-gray-900">
                    💰 Total Semua Transaksi: 
                    <span class="text-green-700">
                        Rp <?php echo e(number_format($grandTotal, 0, ',', '.')); ?>

                    </span>
                </h3>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/laporan/index.blade.php ENDPATH**/ ?>