<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Tailwind 3</title>
    
    <!-- Tailwind CSS -->
    <link href="<?= base_url('css/output.css') ?>" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-5xl font-bold text-blue-600 mb-4">
                🎉 Tailwind 3 + CodeIgniter 4
            </h1>
            <p class="text-xl text-gray-700 mb-8">
                Tailwind CSS berhasil terinstall!
            </p>
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                Test Button
            </button>
        </div>
    </div>
</body>
</html>