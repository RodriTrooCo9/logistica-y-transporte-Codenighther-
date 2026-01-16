<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transporte y Logística</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }
        .sidebar-active {
            background-color: #4F46E5;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col">
        <div class="h-16 flex items-center justify-center border-b border-gray-100">
            <h1 class="text-2xl font-bold text-indigo-600"><i class="fas fa-paw mr-2"></i>Mascotas</h1>
        </div>
        <nav class="flex-1 overflow-y-auto py-4">
            <ul class="space-y-1 px-2">
                <li>
                    <a href="<?= base_url('dashboard') ?>" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors <?= uri_string() == 'dashboard' ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600' ?>">
                        <i class="fas fa-chart-line w-6"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('users') ?>" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors <?= strpos(uri_string(), 'users') === 0 ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600' ?>">
                        <i class="fas fa-users w-6"></i>
                        <span class="font-medium">Usuarios</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('duenos') ?>" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors <?= strpos(uri_string(), 'duenos') === 0 ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600' ?>">
                        <i class="fas fa-user-friends w-6"></i>
                        <span class="font-medium">Dueños</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('mascotas') ?>" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors <?= strpos(uri_string(), 'mascotas') === 0 ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600' ?>">
                        <i class="fas fa-paw w-6"></i>
                        <span class="font-medium">Mascotas</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('enfermedades') ?>" class="flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors <?= strpos(uri_string(), 'enfermedades') === 0 ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600' ?>">
                        <i class="fas fa-viruses w-6"></i>
                        <span class="font-medium">Enfermedades</span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="border-t border-gray-100 p-4">
            <a href="<?= base_url('logout') ?>" class="flex items-center px-4 py-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                <i class="fas fa-sign-out-alt w-6"></i>
                <span class="font-medium">Cerrar Sesión</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 shadow-sm z-10">
            <button class="md:hidden text-gray-500 focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <i class="fas fa-search text-gray-400"></i>
                    </span>
                    <input type="text" class="pl-10 pr-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Buscar...">
                </div>
                <div class="flex items-center space-x-2">
                   
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

</body>
</html>
