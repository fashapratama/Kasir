

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-gray-100 min-h-screen flex items-center justify-center">
        <div class="relative bg-gradient-to-br from-purple-700 via-indigo-700 to-blue-700 text-white p-10 rounded-3xl shadow-2xl text-center max-w-3xl w-full transform transition-all duration-500 hover:scale-105 hover:shadow-indigo-500/50">
            
            
            <div class="mb-4">
                <svg class="mx-auto h-16 w-16 text-white animate-pulse" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h18M9 3v18m6-18v18M4.5 9h15M4.5 15h15" />
                </svg>
            </div>

            
            <h1 class="text-4xl md:text-5xl font-extrabold mb-2 animate-fade-in-down">Selamat Datang di</h1>
            <h2 class="text-3xl md:text-4xl font-bold underline decoration-white decoration-4 mb-4 animate-fade-in-up">Toko Kasir BlackFlavor</h2>

            
            <p class="text-lg md:text-xl font-medium leading-relaxed animate-fade-in-up-delay mb-6">
                Nikmati kemudahan mengelola penjualan, produk, dan laporan dalam satu platform modern & responsif.
            </p>

            
            <div class="flex flex-wrap justify-center gap-4 animate-fade-in-up-delay">
                <?php if(auth()->user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('produk.index')); ?>"
                       class="px-5 py-2 bg-white text-indigo-700 font-semibold rounded-full shadow-md hover:bg-indigo-50 hover:scale-105 transition">
                        Kelola Produk
                    </a>
                    <a href="<?php echo e(route('laporan.index')); ?>"
                       class="px-5 py-2 bg-white text-indigo-700 font-semibold rounded-full shadow-md hover:bg-indigo-50 hover:scale-105 transition">
                        Laporan
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('pelanggan.index')); ?>"
                       class="px-5 py-2 bg-white text-indigo-700 font-semibold rounded-full shadow-md hover:bg-indigo-50 hover:scale-105 transition">
                        Pelanggan
                    </a>
                    <a href="<?php echo e(route('transaksi.index')); ?>"
                       class="px-5 py-2 bg-white text-indigo-700 font-semibold rounded-full shadow-md hover:bg-indigo-50 hover:scale-105 transition">
                        Transaksi
                    </a>
                <?php endif; ?>
            </div>

            
            <div class="absolute -inset-1 bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 blur-xl opacity-30 rounded-3xl z-[-1]"></div>
        </div>
    </div>

    <style>
        @keyframes fade-in-down {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes fade-in-up {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down {
            animation: fade-in-down 1s ease-out forwards;
        }
        .animate-fade-in-up {
            animation: fade-in-up 1.2s ease-out forwards;
        }
        .animate-fade-in-up-delay {
            animation: fade-in-up 1.6s ease-out forwards;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/dashboard.blade.php ENDPATH**/ ?>