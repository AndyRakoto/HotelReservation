<?= $this->extend('layouts/public_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-6 py-10">

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">

        <div class="lg:col-span-7">
            
            <div class="mb-4">
                <?php if (!empty($room['image1'])): ?>
                    <img src="<?= base_url($room['image1']) ?>" 
                        class="w-full h-[300px] object-cover rounded-xl shadow-xl"
                        alt="<?= $room['nom'] ?>">
                <?php else: ?>
                    <div class="w-full h-[520px] bg-gray-200 rounded-xl flex items-center justify-center">
                        <i class="fas fa-image text-8xl text-gray-300"></i>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="grid grid-cols-2 gap-4">
                <img src="<?= base_url($room['image2']) ?>" 
                    class="w-full h-56 object-cover rounded-xl shadow-md hover:shadow-lg transition" alt="">
                <img src="<?= base_url($room['image3']) ?>" 
                    class="w-full h-56 object-cover rounded-xl shadow-md hover:shadow-lg transition" alt="">
            </div>
        </div>

    
        <div class="lg:col-span-5">
            <div class="sticky top-6">
                
                
                <div class="mb-6">
                    <span class="text-sm text-gray-500 tracking-wider">À PARTIR DE</span>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span class="text-6xl font-bold text-gray-900"><?= number_format($room['prix'], 0, ',', ' ') ?></span>
                        <span class="text-2xl text-gray-500">MGA</span>
                        <span class="text-lg text-gray-500 ml-1">/nuit</span>
                    </div>
                </div>

               
                <a href="/reserver/<?=$room['id']?>" 
                class="block w-full text-center py-4 bg-gray-900 hover:bg-black text-white text-lg font-semibold rounded-2xl mb-8 transition">
                    Réserver cette chambre
                </a>

              
                <div class="bg-white border border-gray-200 rounded-3xl p-7">
                    <h3 class="font-semibold text-xl mb-5">Caractéristiques</h3>
                    <div class="space-y-4 text-gray-600">
                        <div class="flex items-center gap-4">
                            <i class="fas fa-users text-yellow-600 w-5"></i>
                            <span>Jusqu’à <strong><?= $room['capacite_max'] ?? '2' ?></strong> personnes</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <i class="fas fa-bed text-yellow-600 w-5"></i>
                            <span><strong><?= $room['type'] ?></strong></span>
                        </div>
                        <div class="flex items-center gap-4">
                            <i class="fas fa-expand text-yellow-600 w-5"></i>
                            <span><?=$room['superficie']?>m² de superficie</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <i class="fas fa-sun text-yellow-600 w-5"></i>
                            <span>Terrasse Panoramique</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900"><?= $room['nom'] ?></h1>
            <p class="text-gray-500 mt-1"><?= $room['type'] ?></p>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

       
        <div class="lg:col-span-2">
            <h3 class="font-semibold text-xl mb-4">L'Élégance au Sommet</h3>
            <div class="text-gray-600 leading-relaxed space-y-4">
                <p>
                    <?=$room['description']?>
                </p>
            </div>
        </div>

        <!-- Caractéristiques -->
        <!-- <div>
            <div class="bg-white border border-gray-200 rounded-3xl p-6">
                <h3 class="font-semibold text-lg mb-4">Caractéristiques</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center gap-3">
                        <i class="fas fa-users text-yellow-600 w-5"></i>
                        <span>Jusqu’à personnes</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-expand text-yellow-600 w-5"></i>
                        <span>150 m² de superficie</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-bed text-yellow-600 w-5"></i>
                        <span>1 Lit King, 1 Canapé-lit</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-sun text-yellow-600 w-5"></i>
                        <span>Terrasse Panoramique</span>
                    </li>
                </ul>
            </div>
        </div> -->

    </div>


 
    <div class="mt-10">
        <h3 class="font-semibold text-xl mb-4">Dates deja reservees le :</h3>

        <?php 
            $reservationModel = new \App\Models\ReservationModel();
            $booked = $reservationModel
                ->where('chambre_id', $room['id'])
                ->where('statut', 'confirmee')
                ->orderBy('date_arrivee', 'ASC')
                ->findAll();
        ?>

        <?php if (!empty($booked)): ?>
            <div class="space-y-3">
                <?php foreach ($booked as $b): ?>
                    <div class="flex items-center justify-between bg-red-50 border border-red-200 px-5 py-3 rounded-2xl">
                        <div>
                            <span class="font-medium">Du</span> 
                            <span class="font-semibold"><?= date('d/m/Y', strtotime($b['date_arrivee'])) ?></span>
                            <span class="font-medium mx-2">au</span> 
                            <span class="font-semibold"><?= date('d/m/Y', strtotime($b['date_depart'])) ?></span>
                        </div>
                        <span class="px-3 py-1 text-xs bg-red-200 text-red-700 rounded-full font-medium">
                            Occupée
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500">Aucune réservation confirmée pour le moment. Cette chambre est disponible.</p>
        <?php endif; ?>
    </div>


    <div class="mt-12">
        <h3 class="font-semibold text-xl mb-5">Équipements & Privilèges</h3>
        <div class="flex flex-wrap gap-3">
            <div class="flex items-center gap-2 px-5 py-3 bg-gray-100 rounded-2xl text-sm">
                <i class="fas fa-wifi text-yellow-600"></i>
                <span>Wi-Fi Premium</span>
            </div>
            <div class="flex items-center gap-2 px-5 py-3 bg-gray-100 rounded-2xl text-sm">
                <i class="fas fa-spa text-yellow-600"></i>
                <span>Spa Privé</span>
            </div>
            <div class="flex items-center gap-2 px-5 py-3 bg-gray-100 rounded-2xl text-sm">
                <i class="fas fa-user-tie text-yellow-600"></i>
                <span>Majordome 24/7</span>
            </div>
            <div class="flex items-center gap-2 px-5 py-3 bg-gray-100 rounded-2xl text-sm">
                <i class="fas fa-glass-martini text-yellow-600"></i>
                <span>Mini-bar Offert</span>
            </div>
        </div>
    </div>

 
    <div class="mt-14">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-semibold text-xl">Avis de nos clients</h3>
            <a href="#" class="text-sm text-gray-500 hover:text-gray-700">Lire tous les avis →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white border border-gray-200 rounded-3xl p-6">
                <div class="flex text-yellow-500 mb-3">★★★★★</div>
                <p class="text-gray-600 italic">"Un séjour inoubliable. La vue depuis cette suite est tout simplement à
                    couper le souffle."</p>
                <p class="text-sm text-gray-500 mt-4">— Sophie M. • Octobre 2023</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-3xl p-6">
                <div class="flex text-yellow-500 mb-3">★★★★★</div>
                <p class="text-gray-600 italic">"Chaque détail est soigné. Le service est exceptionnel. Nous reviendrons
                    sans hésiter."</p>
                <p class="text-sm text-gray-500 mt-4">— Jean-Marc T. • Septembre 2023</p>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>