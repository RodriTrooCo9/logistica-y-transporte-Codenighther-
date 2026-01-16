<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Gestión de Usuarios</h1>
    <a href="<?= base_url('users/new') ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg flex items-center transition-colors">
   
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <!-- ... -->
            <tbody>
                <?php if(!empty($users)): ?>
                    <?php foreach($users as $user): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-6">#<?= esc($user['id']) ?></td>
                            <td class="py-3 px-6 font-medium text-gray-800"><?= esc($user['name']) ?></td>
                            <td class="py-3 px-6"><?= esc($user['email']) ?></td>
                            <td class="py-3 px-6 text-sm"><?= esc($user['create_at']) ?></td>
                            <td class="py-3 px-6 text-right flex items-center justify-end">
                                <a href="<?= base_url('users/' . $user['id'] . '/edit') ?>" class="text-blue-500 hover:text-blue-700 mx-1"><i class="fas fa-edit"></i></a>
                                <form action="<?= base_url('users/' . $user['id']) ?>" method="post" class="inline">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="text-red-500 hover:text-red-700 mx-1" onclick="return confirm('¿Seguro?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
