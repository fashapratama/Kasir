

<?php $__env->startSection('title', 'Registrasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-center">📝 Registrasi</h2>

    <?php if($errors->any()): ?>
        <div class="mb-4 text-red-500">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>• <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('register')); ?>" method="POST" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block font-semibold">Nama</label>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Password</label>
            <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Role</label>
            <select name="role" class="w-full px-4 py-2 border rounded-lg">
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>
        </div>
        <button type="submit" class="w-full btn btn-tambah">Daftar</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/auth/register.blade.php ENDPATH**/ ?>