

<?php $__env->startSection('title', 'Edit Pelanggan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-center">✏️ Edit Pelanggan</h2>

    <?php if($errors->any()): ?>
        <div class="mb-4 text-red-500">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>• <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('pelanggan.update', $pelanggan->id)); ?>" method="POST" class="space-y-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        
        <div>
            <label class="block font-semibold">Nama</label>
            <input type="text" name="nama" value="<?php echo e(old('nama', $pelanggan->nama)); ?>" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Telepon</label>
            <input type="text" name="telepon" value="<?php echo e(old('telepon', $pelanggan->telepon)); ?>" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Alamat</label>
            <textarea name="alamat" class="w-full px-4 py-2 border rounded-lg" rows="3"><?php echo e(old('alamat', $pelanggan->alamat)); ?></textarea>
        </div>

        <button type="submit" class="w-full btn btn-tambah">Simpan Perubahan</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/pelanggan/edit.blade.php ENDPATH**/ ?>