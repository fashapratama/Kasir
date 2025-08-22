

<?php $__env->startSection('title', 'Data Transaksi'); ?>

<?php $__env->startSection('content'); ?>
<?php $role = Auth::user()->role ?? ''; ?>

<div class="p-8 max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">📊 Data Transaksi</h1>

        <?php if($role === 'petugas'): ?>
            <a href="<?php echo e(route('transaksi.create')); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-base font-semibold rounded-xl shadow-lg transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Transaksi
            </a>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-base text-gray-800">
            <thead class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white">
                <tr>
                    <th class="py-4 px-6 text-left font-semibold">Produk</th>
                    <th class="py-4 px-6 text-left font-semibold">Pelanggan</th>
                    <th class="py-4 px-6 text-center font-semibold">Jumlah</th>
                    <th class="py-4 px-6 text-center font-semibold">Total</th>
                    <th class="py-4 px-6 text-center font-semibold">Tanggal</th>
                </tr>
            </thead>
            <tbody class="bg-gray-50 divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-white transition-all duration-200 ease-in-out group">
                        <td class="py-4 px-6 group-hover:pl-8 transition-all duration-200"><?php echo e($transaksi->produk->nama); ?></td>
                        <td class="py-4 px-6"><?php echo e($transaksi->pelanggan->nama ?? '-'); ?></td>
                        <td class="py-4 px-6 text-center"><?php echo e($transaksi->jumlah); ?></td>
                        <td class="py-4 px-6 text-center text-green-600 font-bold">Rp <?php echo e(number_format($transaksi->total, 0, ',', '.')); ?></td>
                        <td class="py-4 px-6 text-center text-gray-600"><?php echo e(\Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('d F Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="py-6 px-6 text-center text-gray-500 italic">Belum ada data transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/transaksi/index.blade.php ENDPATH**/ ?>