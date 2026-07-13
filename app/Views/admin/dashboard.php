<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto">

 
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Bonjour</h1>
            <p class="text-gray-600">Voici un aperçu de l'activité de Radissonblue pour aujourd'hui.</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500"><?= date('l d F Y') ?></p>
        </div>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white rounded-3xl p-6 border border-gray-200">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Chambres</p>
                    <p class="text-5xl font-bold mt-2"><?= $totalChambres ?></p>
                </div>
                <div class="bg-blue-100 text-blue-600 p-4 rounded-2xl self-start">
                    <i class="fas fa-bed text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-gray-200">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm text-gray-500">Disponibles</p>
                    <p class="text-5xl font-bold mt-2 text-green-600"><?= $chambresDisponibles ?></p>
                </div>
                <div class="bg-green-100 text-green-600 p-4 rounded-2xl self-start">
                    <i class="fas fa-check-circle text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-gray-200">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm text-gray-500">Occupées</p>
                    <p class="text-5xl font-bold mt-2 text-yellow-600"><?= $chambresOccupees ?></p>
                </div>
                <div class="bg-yellow-100 text-yellow-600 p-4 rounded-2xl self-start">
                    <i class="fas fa-user text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-gray-200">
            <div class="flex justify-between">
                <div>
                    <p class="text-sm text-gray-500">Taux d'Occupation</p>
                    <p class="text-5xl font-bold mt-2"><?= $tauxOccupation ?>%</p>
                </div>
                <div class="bg-purple-100 text-purple-600 p-4 rounded-2xl self-start">
                    <i class="fas fa-chart-pie text-3xl"></i>
                </div>
            </div>
        </div>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="bg-white rounded-3xl p-6 border border-gray-200 lg:col-span-1">
            <h3 class="font-semibold text-lg mb-4">Actions rapides</h3>
            <div class="space-y-3">
                <a href="/admin/rooms/create" 
                   class="flex items-center justify-center gap-2 w-full bg-gray-900 hover:bg-black text-white py-3 rounded-2xl font-medium transition">
                    <i class="fas fa-plus"></i>
                    <span>Ajouter une chambre</span>
                </a>
                
                <a href="/admin/rooms" 
                   class="flex items-center justify-center gap-2 w-full border border-gray-300 hover:bg-gray-50 py-3 rounded-2xl font-medium transition">
                    <i class="fas fa-list"></i>
                    <span>Voir toutes les chambres</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-gray-200 lg:col-span-2">
            <h3 class="font-semibold text-lg mb-4">Répartition des chambres</h3>
            
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-green-600 font-medium">Disponibles</span>
                        <span><?= $chambresDisponibles ?> / <?= $totalChambres ?></span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full" style="width: <?= $totalChambres > 0 ? ($chambresDisponibles / $totalChambres * 100) : 0 ?>%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-yellow-600 font-medium">Occupées</span>
                        <span><?= $chambresOccupees ?> / <?= $totalChambres ?></span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-yellow-500 h-3 rounded-full" style="width: <?= $totalChambres > 0 ? ($chambresOccupees / $totalChambres * 100) : 0 ?>%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600 font-medium">En nettoyage</span>
                        <span><?= $chambresNettoyage?> / <?= $totalChambres ?></span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-gray-500 h-3 rounded-full" style="width: <?= $totalChambres > 0 ? ($chambresNettoyage / $totalChambres * 100) : 0 ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<?= $this->endSection() ?>