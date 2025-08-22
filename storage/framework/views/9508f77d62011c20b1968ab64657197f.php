<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Kasir BlackFlavor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'gradient-x': 'gradient-x 8s ease infinite',
                    },
                    keyframes: {
                        'gradient-x': {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        },
                    },
                }
            }
        }
    </script>
    <style>
        body {
            background: linear-gradient(270deg, #667eea, #764ba2, #6b7280);
            background-size: 600% 600%;
            animation: gradient-x 12s ease infinite;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen font-sans">

    <form method="POST" action="<?php echo e(route('login')); ?>"
        class="bg-white/20 backdrop-blur-lg p-10 rounded-3xl shadow-2xl w-full max-w-md border border-white/20 transition-all">
        <?php echo csrf_field(); ?>

        <div class="mb-8 text-center">
            <h2 class="text-4xl font-extrabold text-white drop-shadow-md">Login</h2>
            <p class="text-md text-white/80 mt-1">Selamat datang di KasirBlackFlavor</p>
        </div>

        <div class="mb-6 relative">
            <label for="email" class="block mb-2 text-white font-medium">Email</label>
            <div class="relative">
                <svg class="w-5 h-5 text-gray-400 absolute top-3.5 left-3" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 12H8m0 0l4-4m0 0l4 4m-4-4v8"></path>
                </svg>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700" />
            </div>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-200 mt-1 text-sm"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-8 relative">
            <label for="password" class="block mb-2 text-white font-medium">Password</label>
            <div class="relative">
                <svg class="w-5 h-5 text-gray-400 absolute top-3.5 left-3" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 11c1.104 0 2 .896 2 2v2h-4v-2c0-1.104.896-2 2-2zm6 2v2a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-2a6 6 0 1 1 12 0z"></path>
                </svg>
                <input id="password" type="password" name="password" required
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700" />
            </div>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-200 mt-1 text-sm"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <button type="submit"
            class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-300">
            Masuk
        </button>
    </form>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\kasirnya-19037\resources\views/auth/login.blade.php ENDPATH**/ ?>