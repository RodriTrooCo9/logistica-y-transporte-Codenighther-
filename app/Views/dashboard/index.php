<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <!-- Stat Card -->
    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center border border-gray-100">
        <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
            <i class="fas fa-paw text-xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Mascotas Registradas</p>
            <p class="text-2xl font-bold text-gray-800"><?= esc($total_mascotas) ?></p>
        </div>
    </div>
    <!-- Stat Card (Placeholder for Enfermedades or Users) -->
     <div class="bg-white rounded-xl shadow-sm p-6 flex items-center border border-gray-100">
        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
            <i class="fas fa-users text-xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Usuarios</p>
            <p class="text-2xl font-bold text-gray-800">-</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4">Mascotas Recientes</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-gray-400 border-b border-gray-100">
                    <th class="py-3 px-4 font-normal text-sm">ID</th>
                    <th class="py-3 px-4 font-normal text-sm">Nombre</th>
                    <th class="py-3 px-4 font-normal text-sm">Tipo</th>
                    <th class="py-3 px-4 font-normal text-sm">Edad</th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                <?php if(!empty($recent_mascotas)): ?>
                    <?php foreach($recent_mascotas as $mascota): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 px-4">#<?= esc($mascota['id']) ?></td>
                        <td class="py-3 px-4 font-medium text-gray-800"><?= esc($mascota['nombre']) ?></td>
                        <td class="py-3 px-4"><?= esc($mascota['tipo']) ?></td>
                        <td class="py-3 px-4"><?= esc($mascota['edad']) ?> años</td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="py-4 text-center text-gray-400">No hay mascotas recientes.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
