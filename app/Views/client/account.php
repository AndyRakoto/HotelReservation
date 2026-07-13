<?= $this->extend('layouts/public_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto px-6 py-12">

 
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Mon Compte</h1>
            <p class="text-gray-600 mt-1">Bienvenue, <?= session()->get('client_name') ?> !</p>
        </div>
        <a href="/logout" class="px-5 py-2.5 text-red-600 hover:text-red-700 border border-red-200 hover:bg-red-50 rounded-2xl text-sm font-medium transition">
            Se déconnecter
        </a>
    </div>


    <div>
        <h2 class="text-2xl font-semibold mb-6">Mes Réservations</h2>

        <?php if (!empty($reservations)): ?>
            <div class="space-y-6">
                <?php foreach ($reservations as $res): ?>
                    <div class="bg-white border border-gray-200 rounded-3xl p-6 hover:shadow-md transition">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                           
                            <div class="flex-1">
                                <h3 class="text-2xl font-semibold text-gray-900"><?= $res['chambre_nom'] ?></h3>
                                <p class="text-gray-500 mt-1"><?= $res['chambre_type'] ?></p>

                                <div class="mt-4 text-sm text-gray-600 space-y-1">
                                    <p><strong>Arrivée :</strong> <?= date('d F Y', strtotime($res['date_arrivee'])) ?></p>
                                    <p><strong>Départ :</strong> <?= date('d F Y', strtotime($res['date_depart'])) ?></p>
                                    <p><strong>Personnes :</strong> <?= $res['nombre_personnes'] ?></p>
                                </div>
                            </div>

                           
                            <div class="text-right min-w-[180px]">
                                <div class="text-3xl font-bold text-gray-900 mb-1">
                                    <?= number_format($res['prix_total'], 0, ',', ' ') ?> MGA
                                </div>

                                <div class="mb-4">
                                    <?php if ($res['statut'] == 'en_attente'): ?>
                                        <span class="inline-block px-4 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full font-medium">En attente de confirmation</span>
                                    <?php elseif ($res['statut'] == 'confirmee'): ?>
                                        <span class="inline-block px-4 py-1 text-sm bg-green-100 text-green-700 rounded-full font-medium">Confirmée</span>
                                    <?php else: ?>
                                        <span class="inline-block px-4 py-1 text-sm bg-gray-200 text-gray-600 rounded-full font-medium"><?= ucfirst($res['statut']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($res['statut'] == 'en_attente'): ?>
                                    <form action="/reservations/cancel/<?= $res['id'] ?>" method="post" 
                                          onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ? (Remboursement à 75 %)')">
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-700 text-sm font-medium underline">
                                            Annuler la réservation (-25%)
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12 bg-white border border-gray-200 rounded-3xl">
                <p class="text-gray-500">Vous n’avez pas encore effectué de réservation.</p>
                <a href="/rooms" class="mt-4 inline-block text-yellow-600 hover:text-yellow-700 font-medium">Voir les chambres disponibles →</a>
            </div>
        <?php endif; ?>
    </div>

</div>

<?= $this->endSection() ?>