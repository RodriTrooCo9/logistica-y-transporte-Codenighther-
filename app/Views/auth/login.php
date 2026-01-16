<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mascotas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
    <div class="text-center mb-6">
        <h1 class="text-3xl font-bold text-indigo-600"><i class="fas fa-truck-fast"></i> Mascotas</h1>
        <p class="text-gray-500 mt-2">Bienvenido de nuevo</p>
    </div>

    <?php if(session()->getFlashdata('msg')):?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <?= session()->getFlashdata('msg') ?>
        </div>
    <?php endif;?>

    <form action="<?= base_url('login') ?>" method="post">
        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i class="fas fa-envelope text-gray-400"></i>
                </span>
                <input type="email" name="email" id="email" class="pl-10 w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" placeholder="ejemplo@correo.com" required>
            </div>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
            Ingresar
        </button>
    </form>
    
    <p class="text-center text-gray-400 text-sm mt-6">
        &copy; veterinaria jose jose 
    </p>
</div>

</body>
</html>
