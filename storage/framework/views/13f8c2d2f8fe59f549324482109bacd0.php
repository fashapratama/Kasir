

<?php $__env->startSection('title', 'Kelola Produk'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $role = Auth::user()->role ?? '';
?>

<div class="p-8 space-y-8">
    <div class="flex justify-between items-center">
        <h1 class="text-4xl font-extrabold text-gray-800">📦 Kelola Produk</h1>

        <?php if($role !== 'petugas'): ?>
        <a href="<?php echo e(route('produk.create')); ?>" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-base font-semibold rounded-xl shadow-lg transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Produk
        </a>
        <?php endif; ?>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg shadow-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-gray-800 text-base">
            <thead class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white text-left">
                <tr>
                    <th class="py-4 px-6 font-semibold">Nama Produk</th>
                    <th class="py-4 px-6 text-center font-semibold">Harga</th>
                    <th class="py-4 px-6 text-center font-semibold">Stok</th>
                    <th class="py-4 px-6 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-gray-50 divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $produks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-white transition-all duration-200 ease-in-out group">
                        <td class="py-4 px-6 group-hover:pl-8 transition-all duration-200"><?php echo e($produk->nama); ?></td>
                        <td class="py-4 px-6 text-center">Rp <?php echo e(number_format($produk->harga, 0, ',', '.')); ?></td>
                        <td class="py-4 px-6 text-center"><?php echo e($produk->stok); ?></td>
                        <td class="py-4 px-6 text-center space-x-2">
                            <?php if($role !== 'petugas'): ?>
                                <a href="<?php echo e(route('produk.edit', $produk->id)); ?>" class="inline-block px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-white rounded-lg text-sm font-medium shadow">
                                    ✏️ Edit
                                </a>
                                <form action="<?php echo e(route('produk.destroy', $produk->id)); ?>" method="POST" class="inline-block">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button onclick="return confirm('Yakin ingin menghapus?')" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium shadow">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-sm text-gray-400 italic">Tidak tersedia</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="py-6 px-6 text-center text-gray-500 italic">Belum ada produk tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/produk/index.blade.php ENDPATH**/ ?>