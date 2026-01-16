<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Editar Viaje</h1>
        <a href="<?= base_url('trips') ?>" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
    </div>

    <?php if (session()->has('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul>
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <form action="<?= base_url('trips/' . $trip['id']) ?>" method="post">
        <input type="hidden" name="_method" value="PUT">
        
        <div class="grid grid-cols-1 gap-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="origen" class="block text-sm font-medium text-gray-700 mb-1">Origen</label>
                    <input type="text" name="origen" id="origen" value="<?= old('origen', $trip['origen']) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label for="destino" class="block text-sm font-medium text-gray-700 mb-1">Destino</label>
                    <input type="text" name="destino" id="destino" value="<?= old('destino', $trip['destino']) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>

            <div>
                <label for="vehiculo_id" class="block text-sm font-medium text-gray-700 mb-1">Vehículo Asignado</label>
                <select name="vehiculo_id" id="vehiculo_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Seleccione...</option>
                    <?php foreach ($vehiculos as $v): ?>
                        <option value="<?= $v['id'] ?>" <?= old('vehiculo_id', $trip['vehiculo_id']) == $v['id'] ? 'selected' : '' ?>>
                            <?= esc($v['matricula']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="estado_id" class="block text-sm font-medium text-gray-700 mb-1">Estado del Viaje</label>
                <select name="estado_id" id="estado_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Seleccione...</option>
                    <?php foreach ($estados as $e): ?>
                        <option value="<?= $e['id'] ?>" <?= old('estado_id', $trip['estado_id']) == $e['id'] ? 'selected' : '' ?>>
                            <?= esc($e['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Actualizar Viaje
                </button>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
