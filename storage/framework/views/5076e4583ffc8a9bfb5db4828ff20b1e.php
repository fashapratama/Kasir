<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Aplikasi Kasir'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .btn {
            @apply inline-block px-4 py-2 rounded-lg text-sm font-semibold shadow text-white transition duration-200;
        }
        .btn-edit {
            background-color: #facc15;
        }
        .btn-edit:hover {
            background-color: #eab308;
        }
        .btn-hapus {
            background-color: #ef4444;
        }
        .btn-hapus:hover {
            background-color: #dc2626;
        }
        .btn-tambah {
            background-color: #2563eb;
            font-weight: 600;
        }
        .btn-tambah:hover {
            background-color: #1d4ed8;
        }

        th {
            @apply text-left font-semibold px-6 py-4 bg-blue-600 text-white;
        }
        td {
            @apply px-6 py-4 text-gray-700;
        }
        tr:hover {
            @apply bg-blue-50;
        }

        .no-data {
            @apply text-center py-6 text-gray-500 italic;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-gray-900 to-gray-800 text-white p-6 space-y-6 shadow-xl">
            <h1 class="text-3xl font-bold text-blue-400 tracking-wide">Kasir BlackFlavor</h1>
            <nav class="space-y-3 mt-8">
               <?php
    $role = Auth::user()->role ?? '';
?>

<nav class="space-y-3 mt-8">
    <?php if($role === 'admin'): ?>
        <a href="<?php echo e(route('produk.index')); ?>" class="block px-4 py-2 rounded-lg hover:bg-blue-500 transition duration-200">📦 Kelola Produk</a>
        <a href="<?php echo e(route('pelanggan.index')); ?>" class="block px-4 py-2 rounded-lg hover:bg-blue-500 transition duration-200">👥 Pelanggan</a>
        <a href="<?php echo e(route('laporan.index')); ?>" class="block px-4 py-2 rounded-lg hover:bg-blue-500 transition duration-200">📊 Laporan</a>
        <a href="<?php echo e(route('register.form')); ?>" class="block px-4 py-2 rounded-lg hover:bg-green-600 transition duration-200">📝 Registrasi</a>
    <?php elseif($role === 'petugas'): ?>
        <a href="<?php echo e(route('produk.index')); ?>" class="block px-4 py-2 rounded-lg hover:bg-blue-500 transition duration-200">📦 Kelola Produk</a>
        <a href="<?php echo e(route('transaksi.index')); ?>" class="block px-4 py-2 rounded-lg hover:bg-blue-500 transition duration-200">💳 Transaksi</a>
        <a href="<?php echo e(route('pelanggan.index')); ?>" class="block px-4 py-2 rounded-lg hover:bg-blue-500 transition duration-200">👥 Pelanggan</a>
    <?php endif; ?>
</nav>


                <!-- Logout -->
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="mt-4">
                    <?php echo csrf_field(); ?>
                    <button class="w-full text-left block px-4 py-2 rounded-lg hover:bg-red-600 transition duration-200">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 bg-gray-50 p-8 overflow-y-auto">
            <div class="max-w-7xl mx-auto space-y-6">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/layout.blade.php ENDPATH**/ ?>