<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto">

    <div class="bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Client</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Chambre</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Dates</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Montant</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Statut</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                <?php foreach ($reservations as $res): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium"><?= $res['client_nom'] ?></td>
                    <td class="px-6 py-4"><?= $res['chambre_nom'] ?></td>
                    <td class="px-6 py-4 text-gray-600">
                        <?= date('d/m/Y', strtotime($res['date_arrivee'])) ?> → <?= date('d/m/Y', strtotime($res['date_depart'])) ?>
                    </td>
                    <td class="px-6 py-4 font-semibold"><?= number_format($res['prix_total'], 0, ',', ' ') ?> MGA</td>
                    <td class="px-6 py-4">
                        <?php if ($res['statut'] == 'en_attente'): ?>
                            <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">En attente</span>
                        <?php elseif ($res['statut'] == 'confirmee'): ?>
                            <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Confirmée</span>
                        <?php else: ?>
                            <span class="px-3 py-1 text-xs font-medium bg-gray-200 text-gray-600 rounded-full"><?= ucfirst($res['statut']) ?></span>
                        <?php endif; ?>
                    </td>
                    
                    <td class="px-6 py-4 text-center">
                        <?php if ($res['statut'] == 'en_attente'): ?>
                            <div class="flex justify-center gap-2">
                              
                                <form action="/admin/reservations/confirm/<?= $res['id'] ?>" method="post">
                                    <button type="submit" 
                                            class="px-4 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-2xl font-medium">
                                        Confirmer
                                    </button>
                                </form>

                                <!-- Bouton Refuser -->
                                <form action="/admin/reservations/refuse/<?= $res['id'] ?>" method="post" 
                                    onsubmit="return confirm('Voulez-vous vraiment refuser cette réservation ?')">
                                    <button type="submit" 
                                            class="px-4 py-1.5 text-sm bg-red-600 hover:bg-red-700 text-white rounded-2xl font-medium">
                                        Refuser
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="text-gray-400 text-sm">—</span>
                        <?php endif; ?>
                    </td>

                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection() ?>