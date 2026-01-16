<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Editar Mascota</h1>
        <a href="<?= base_url('mascotas') ?>" class="text-gray-500 hover:text-gray-700">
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

    <form action="<?= base_url('mascotas/' . $mascota['id']) ?>" method="post">
        <input type="hidden" name="_method" value="PUT">
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label for="dueno_id" class="block text-sm font-medium text-gray-700 mb-1">Dueño</label>
                <select name="dueno_id" id="dueno_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Seleccione Dueño...</option>
                    <?php if(!empty($duenos)): ?>
                        <?php foreach($duenos as $dueno): ?>
                            <option value="<?= $dueno['id'] ?>" <?= (old('dueno_id', $mascota['dueno_id']) == $dueno['id']) ? 'selected' : '' ?>>
                                <?= esc($dueno['nombre']) ?> <?= esc($dueno['apellido']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                <input type="text" name="nombre" id="nombre" value="<?= old('nombre', $mascota['nombre']) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ej: Firulais">
            </div>

            <div>
                <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select name="tipo" id="tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Seleccione...</option>
                    <option value="Perro" <?= (old('tipo', $mascota['tipo']) == 'Perro') ? 'selected' : '' ?>>Perro</option>
                    <option value="Gato" <?= (old('tipo', $mascota['tipo']) == 'Gato') ? 'selected' : '' ?>>Gato</option>
                    <option value="Ave" <?= (old('tipo', $mascota['tipo']) == 'Ave') ? 'selected' : '' ?>>Ave</option>
                    <option value="Otro" <?= (old('tipo', $mascota['tipo']) == 'Otro') ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>

            <div>
                <label for="edad" class="block text-sm font-medium text-gray-700 mb-1">Edad (Años)</label>
                <input type="number" name="edad" id="edad" value="<?= old('edad', $mascota['edad']) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ej: 3">
            </div>

            <div>
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Breve descripción..."><?= old('descripcion', $mascota['descripcion']) ?></textarea>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Actualizar Mascota
                </button>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
