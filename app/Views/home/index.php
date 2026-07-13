<?= $this->extend('layouts/public_layout') ?>
<?= $this->section('content') ?>


<div class="relative min-h-[88vh] flex items-center justify-center bg-cover bg-center no-scrollbar"
     style="background-image: url('<?=base_url('img/1.png')?>');">

    <div class="absolute inset-0 bg-black/45"></div>

    <div class="relative z-10 text-center px-6 max-w-5xl w-full">
        
        <h1 class="text-5xl md:text-6xl font-bold text-white tracking-tighter mb-6">
            L'Art de Vivre Exceptionnel
        </h1>
        
        <p class="text-xl text-white/90 mb-10 max-w-xl mx-auto">
            Découvrez des chambres d’exception au cœur de RADISSONBLUE
        </p>

 
        <div class="bg-white rounded-3xl shadow-2xl p-7 md:p-8 max-w-5xl mx-auto">
            <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                
                <div class="lg:col-span-2 grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">ARRIVÉE</label>
                        <input type="date" class="w-full px-4 py-3.5 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">DÉPART</label>
                        <input type="date" class="w-full px-4 py-3.5 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                </div>

             
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">NOMBRE DE PERSONNE</label>
                    <select class="w-full px-4 py-3.5 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option>1 Personne</option>
                        <option selected>2 Personnes</option>
                        <option>3 Personnes</option>
                        <option>4 Personnes</option>
                    </select>
                </div>

                          <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">TYPE DE CHAMBRE</label>
                    <select class="w-full px-4 py-3.5 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="">Toutes les chambres</option>
                        <option>Suite</option>
                        <option>Deluxe</option>
                        <option>Standard</option>
                        <option>Junior Suite</option>
                    </select>
                </div>

             
                <div class="flex items-end">
                    <button type="button"
                            class="w-full bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-4 rounded-2xl transition text-lg">
                        Rechercher
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <span class="uppercase tracking-[3px] text-yellow-600 text-sm font-semibold">Nos Sélections</span>
            <h2 class="text-3xl font-bold text-gray-900 mt-1">Chambres d'Exception</h2>
        </div>
        <a href="/rooms" class="hidden md:flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900">
            Voir toutes les chambres <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php 
            $featured = array_slice($rooms ?? [], 0, 3);
            foreach ($featured as $room): 
        ?>
        <div class="bg-white border border-gray-200 rounded-3xl overflow-hidden group">
            <div class="relative h-72">
                <img src="<?= base_url($room['image1'] ?? '') ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition" alt="">
                <div class="absolute top-4 left-4">
                    <span class="bg-white/90 text-xs font-bold px-4 py-1 rounded-full tracking-wider">POPULAIRE</span>
                </div>
            </div>

            <div class="p-6">
                <div class="flex justify-between items-start">
                    <h3 class="text-2xl font-semibold"><?= $room['nom'] ?></h3>
                    <div class="text-sm mt-1">★ <span class="font-semibold">4.8</span></div>
                </div>
                <p class="text-gray-500 mt-1"><?= $room['type'] ?></p>

                <div class="mt-6 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-gray-500">À partir de</span><br>
                        <span class="text-2xl font-bold"><?= number_format($room['prix'], 0, ',', ' ') ?>MGA</span>
                        <span class="text-gray-500">/nuit</span>
                    </div>
                    <a href="/rooms/<?=$room['id']?>" class="px-8 py-3 bg-gray-900 text-white rounded-full text-sm font-semibold hover:bg-black transition">Réserver</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>