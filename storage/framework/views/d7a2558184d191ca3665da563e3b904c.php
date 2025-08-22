

<?php $__env->startSection('title', 'Tambah Produk'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Produk</h1>

    <form action="<?php echo e(route('produk.store')); ?>" method="POST" class="space-y-6">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Nama Produk</label>
            <input type="text" name="nama" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-200" placeholder="Contoh: Kopi Hitam" required>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Harga</label>
            <input type="number" name="harga" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-200" placeholder="Contoh: 15000" required>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Stok</label>
            <input type="number" name="stok" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-200" placeholder="Contoh: 100" required>
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="<?php echo e(route('produk.index')); ?>" class="inline-block px-4 py-2 text-sm font-semibold text-gray-600 hover:text-blue-600 transition duration-200">Batal</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow transition duration-200">
                Simpan
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/produk/create.blade.php ENDPATH**/ ?>