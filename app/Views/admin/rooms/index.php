<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto">

    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-2xl flex items-center justify-between">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i>
                <span><?= session()->getFlashdata('success') ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>


    
    <div class="flex justify-end mb-6">
        <a href="/admin/rooms/create" 
           class="inline-flex items-center gap-2 bg-gray-900 hover:bg-black text-white px-6 py-3 rounded-2xl font-semibold transition">
            <i class="fas fa-plus"></i>
            <span>Ajouter une chambre</span>
        </a>
    </div>

    
    <div class="bg-white shadow-sm border border-gray-200 rounded-3xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="text-left text-sm font-semibold text-gray-500">
                    <th class="px-8 py-5">CHAMBRE</th>
                    <th class="px-6 py-5">TYPE</th>
                    <th class="px-6 py-5">ÉTAT</th>
                    <th class="px-6 py-5">TARIF</th>
                    <th class="px-6 py-5 text-center">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                <?php foreach ($rooms as $room): ?>
                <tr class="hover:bg-gray-50 transition">
                    
                   
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <?php if (!empty($room['image1'])): ?>
                                <img src="<?= base_url( $room['image1']) ?>" 
                                    class="w-14 h-14 rounded-2xl object-cover border" alt="<?= $room['nom'] ?>">
                            <?php else: ?>
                                <div class="w-14 h-14 bg-gray-200 rounded-2xl flex items-center justify-center text-gray-400">
                                    <i class="fas fa-image text-xl"></i>
                                </div>
                            <?php endif; ?>

                            <div>
                                <div class="font-semibold text-gray-900"><?= $room['nom'] ?></div>
                                <div class="text-xs text-gray-500"><?= $room['numero'] ?> • ÉTAGE <?= $room['etage'] ?></div>
                            </div>
                        </div>
                    </td>

                    
                    <td class="px-6 py-5 text-gray-600"><?= $room['type'] ?></td>

                    <td class="px-6 py-5">
                        <?php if ($room['statut'] === 'Disponible'): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                <i class="fas fa-check-circle mr-1"></i> Disponible
                            </span>
                        <?php elseif ($room['statut'] === 'Occupée'): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                <i class="fas fa-user mr-1"></i> Occupée
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-200 text-gray-600">
                                <i class="fas fa-broom mr-1"></i> Nettoyage
                            </span>
                        <?php endif; ?>
                    </td>

                    
                    <td class="px-6 py-5 font-medium"><?= number_format($room['prix'], 0, ',', ' ') ?> Ar <span class="text-xs text-gray-500">/ nuit</span></td>

                    


                 
                    <td class="px-6 py-5">
                        <div class="flex items-center justify-center gap-4 text-lg">
                            <a href="/admin/rooms/edit/<?= $room['id']?>" class="text-gray-400 hover:text-yellow-600 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/admin/rooms/delete/<?=$room['id']?>" onclick="return confirm('Voulez-vous vraiment supprimer cette chambre ?')" class="text-gray-400 hover:text-red-600 transition">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>