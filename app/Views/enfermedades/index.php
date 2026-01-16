<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Gestión de Enfermedades</h1>
    <a href="<?= base_url('enfermedades/new') ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg flex items-center transition-colors">
        <i class="fas fa-plus mr-2"></i> Nueva Enfermedad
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
                    <th class="py-3 px-6">Nombre</th>
                    <th class="py-3 px-6">Descripción</th>
                    <th class="py-3 px-6">Tratamiento</th>
                    <th class="py-3 px-6 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($enfermedades)): ?>
                    <?php foreach($enfermedades as $enfermedad): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-6">#<?= esc($enfermedad['id']) ?></td>
                            <td class="py-3 px-6 font-medium text-gray-800"><?= esc($enfermedad['nombre']) ?></td>
                            <td class="py-3 px-6"><?= esc(substr($enfermedad['descripcion'] ?? '', 0, 50)) ?>...</td>
                            <td class="py-3 px-6"><?= esc(substr($enfermedad['tratamiento'] ?? '', 0, 50)) ?>...</td>
                            <td class="py-3 px-6 text-right flex items-center justify-end">
                                <a href="<?= base_url('enfermedades/' . $enfermedad['id'] . '/edit') ?>" class="text-blue-500 hover:text-blue-700 mx-1"><i class="fas fa-edit"></i></a>
                                <form action="<?= base_url('enfermedades/' . $enfermedad['id']) ?>" method="post" class="inline">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="text-red-500 hover:text-red-700 mx-1" onclick="return confirm('¿Seguro?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400">
                            No hay enfermedades registradas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
