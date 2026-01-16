<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Gestión de Mascotas</h1>
    <a href="<?= base_url('mascotas/new') ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg flex items-center transition-colors">
        <i class="fas fa-plus mr-2"></i> Nueva Mascota
    </a>
</div>

<?php if (session()->has('message')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <?= session('message') ?>
    </div>
<?php endif ?>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 font-semibold border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">ID</th>
                    <th class="py-3 px-6">Mascota</th>
                    <th class="py-3 px-6">Dueño</th>
                    <th class="py-3 px-6">Tipo</th>
                    <th class="py-3 px-6">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($mascotas)): ?>
                    <?php foreach($mascotas as $mascota): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-6">#<?= esc($mascota['id']) ?></td>
                            <td class="py-3 px-6 font-medium text-gray-800">
                                <?= esc($mascota['nombre']) ?>
                                <span class="block text-xs text-gray-500"><?= esc($mascota['edad']) ?> años</span>
                            </td>
                            <td class="py-3 px-6">
                                <?php if(!empty($mascota['dueno_nombre'])): ?>
                                    <?= esc($mascota['dueno_nombre']) ?> <?= esc($mascota['dueno_apellido']) ?>
                                <?php else: ?>
                                    <span class="text-gray-400 italic">Sin dueño</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-6"><?= esc($mascota['tipo']) ?></td>
                            <td class="py-3 px-6 text-right flex items-center justify-end">
                                <a href="<?= base_url('mascotas/' . $mascota['id'] . '/edit') ?>" class="text-blue-500 hover:text-blue-700 mx-1"><i class="fas fa-edit"></i></a>
                                <form action="<?= base_url('mascotas/' . $mascota['id']) ?>" method="post" class="inline">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="text-red-500 hover:text-red-700 mx-1" onclick="return confirm('¿Seguro que desea eliminar esta mascota?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="py-6 text-center text-gray-400">
                            No hay mascotas registradas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
