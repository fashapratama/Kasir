

<?php $__env->startSection('title', 'Daftar Pelanggan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $role = Auth::user()->role ?? '';
?>

<div class="max-w-5xl mx-auto bg-white p-8 rounded-2xl shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">📋 Daftar Pelanggan</h1>
        <a href="<?php echo e(route('pelanggan.create')); ?>"
           class="inline-block px-4 py-2 bg-blue-600 text-white text-sm font-bold rounded-lg shadow hover:bg-blue-700 transition">
            + Tambah Pelanggan
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-800 font-semibold rounded-lg">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-700 uppercase tracking-wide text-xs font-bold">
                <tr>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Telepon</th>
                    <th class="px-5 py-3">Alamat</th>
                    <?php if($role !== 'petugas'): ?>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $pelanggans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pelanggan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4 font-semibold text-gray-900"><?php echo e($pelanggan->nama); ?></td>
                        <td class="px-5 py-4 font-semibold text-gray-800"><?php echo e($pelanggan->telepon); ?></td>
                        <td class="px-5 py-4 font-semibold text-gray-800"><?php echo e($pelanggan->alamat); ?></td>
                        <?php if($role !== 'petugas'): ?>
                            <td class="px-5 py-4 text-center space-x-2 font-semibold">
                                <a href="<?php echo e(route('pelanggan.edit', $pelanggan->id)); ?>"
                                   class="inline-block px-3 py-1 text-sm text-blue-600 hover:text-blue-800 font-bold rounded">
                                    ✏️ Edit
                                </a>

                                <form action="<?php echo e(route('pelanggan.destroy', $pelanggan->id)); ?>"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="inline-block px-3 py-1 text-sm text-red-600 hover:text-red-800 font-bold rounded">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="<?php echo e($role !== 'petugas' ? 4 : 3); ?>" class="px-5 py-6 text-center text-gray-500 font-semibold">
                            Belum ada pelanggan yang terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/pelanggan/index.blade.php ENDPATH**/ ?>