<?= $this->extend('layouts/public_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-6 py-12">

    
    <div class="text-center mb-10">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 tracking-tight">Trouvez votre suite idéale.</h1>
    </div>

    
    <div class="bg-white border border-gray-200 shadow-sm rounded-3xl p-6 mb-10">
        <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            
           
            <div class="lg:col-span-1">
                <label class="block text-xs font-medium text-gray-500 mb-1">Type de chambre</label>
                <input type="text" id="searchInput"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    placeholder="Suite Royale, Deluxe...">
            </div>

          
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Arrivée</label>
                <input type="date" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Départ</label>
                <input type="date" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

           
            <div class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Voyageurs</label>
                    <select class="w-full px-2 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option>1 personne</option>
                        <option selected>2 personnes</option>
                        <option>3 personnes</option>
                        <option>4 personnes</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="button"
                            class="px-8 py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded-xl transition whitespace-nowrap">
                        Rechercher
                    </button>
                </div>
            </div>

        </form>
    </div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <span class="text-sm text-gray-500" id="resultsCount"></span>
        </div>

        <div>
            <select id="sortSelect" class="px-4 py-2.5 text-sm border border-gray-300 rounded-xl bg-white">
                <option value="default">Trier par : Recommandé</option>
                <option value="price-low">Prix : Bas → Haut</option>
                <option value="price-high">Prix : Haut → Bas</option>
            </select>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="roomsGrid">
        
        <?php foreach ($rooms as $room): ?>
        <div class="room-card bg-white border border-gray-200 rounded-3xl overflow-hidden hover:shadow-xl transition-all duration-300 group"
             data-name="<?= strtolower($room['nom'] . ' ' . $room['type']) ?>"
             data-price="<?= $room['prix'] ?>">
            
        
            <div class="relative">
                <?php if (!empty($room['image1'])): ?>
                    <img src="<?= base_url($room['image1']) ?>" 
                         class="w-full h-72 object-cover group-hover:scale-[1.02] transition-transform duration-500"
                         alt="<?= $room['nom'] ?>">
                <?php else: ?>
                    <div class="w-full h-72 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-6xl text-gray-300"></i>
                    </div>
                <?php endif; ?>

                <div class="absolute top-4 right-4">
                    <span class="bg-white/95 text-gray-800 text-xs font-semibold px-3.5 py-1 rounded-full shadow">
                        POPULAIRE
                    </span>
                </div>
            </div>

          
            <div class="p-5">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="text-xl font-semibold text-gray-900"><?= $room['nom'] ?></h3>
                    <div class="flex items-center text-sm flex-shrink-0 ml-3">
                        <span class="text-yellow-500">★</span>
                        <span class="ml-1 font-semibold text-gray-800">4.8</span>
                    </div>
                </div>

                <p class="text-gray-500 text-sm mb-3"><?= $room['type'] ?></p>

                <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-2">
                    <?= $room['description'] ?>
                </p>

              
                <div class="flex flex-wrap gap-2 mb-5">
                    <span class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Wi-Fi</span>
                    <span class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Climatisation</span>
                    <span class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Minibar</span>
                </div>

              
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <div>
                        <span class="text-xs text-gray-500">À partir de</span><br>
                        <span class="text-2xl font-bold text-gray-900 price-value"><?= number_format($room['prix'], 0, ',', ' ') ?> MGA</span>
                        <span class="text-sm text-gray-500">/nuit</span>
                    </div>

                    <a href="/rooms/<?=$room['id']?>" class="px-7 py-3 bg-gray-900 hover:bg-black text-white text-sm font-semibold rounded-full transition">
                        Réserver
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const sortSelect = document.getElementById('sortSelect');
    const roomsGrid = document.getElementById('roomsGrid');
    const cards = Array.from(roomsGrid.getElementsByClassName('room-card'));
    const resultsCount = document.getElementById('resultsCount');

    function filterAndSort() {
        const term = searchInput.value.toLowerCase().trim();
        const sortType = sortSelect.value;

        let filtered = cards.filter(card => {
            return card.dataset.name.includes(term);
        });

        if (sortType === 'price-low') {
            filtered.sort((a, b) => parseFloat(a.dataset.price) - parseFloat(b.dataset.price));
        } else if (sortType === 'price-high') {
            filtered.sort((a, b) => parseFloat(b.dataset.price) - parseFloat(a.dataset.price));
        }

        roomsGrid.innerHTML = '';
        filtered.forEach(card => roomsGrid.appendChild(card));

        resultsCount.textContent = `${filtered.length} chambre(s) trouvée(s)`;
    }

    searchInput.addEventListener('input', filterAndSort);
    sortSelect.addEventListener('change', filterAndSort);

    filterAndSort(); 
});
</script>

<?= $this->endSection() ?>