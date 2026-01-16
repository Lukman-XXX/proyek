<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Reset Password - Perabot Kayu' ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white shadow-sm">
    <div class="container mx-auto px-4 h-16 flex justify-between items-center">
        <a href="<?= base_url('/') ?>" class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-amber-700 rounded-lg flex items-center justify-center">
                <span class="text-white text-xl font-bold">🪵</span>
            </div>
            <div>
                <div class="text-lg font-semibold text-gray-800">Karya Perabot</div>
                <div class="text-xs text-gray-500">Furniture Berkualitas</div>
            </div>
        </a>
    </div>
</nav>

<!-- Content -->
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full">

        <div class="bg-white rounded-2xl shadow-xl p-8">

            <!-- Icon -->
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 bg-gradient-to-br from-amber-700 to-amber-900 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>

            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Reset Password</h2>
                <p class="text-gray-600 text-sm">
                    Masukkan password baru untuk akun Anda
                </p>
            </div>

            <!-- Alert -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= base_url('reset-password') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>

                <input type="hidden" name="token" value="<?= esc($token) ?>">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                    <input type="password" name="password" required minlength="6"
                           placeholder="Minimal 6 karakter"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg
                                  focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirm" required minlength="6"
                           placeholder="Ulangi password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg
                                  focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-lg font-semibold text-white
                               bg-gradient-to-r from-amber-700 to-amber-900
                               hover:from-amber-800 hover:to-amber-950 transition">
                    Reset Password
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
