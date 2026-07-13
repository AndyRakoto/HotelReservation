<?= $this->extend('layouts/public_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto px-6 py-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-6 text-center">Confirmer votre réservation</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

       
        <div class="lg:col-span-5">
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden h-full">
                <img src="<?= base_url($chambre['image1'] ?? '') ?>" 
                     class="w-full h-56 object-cover">

                <div class="p-5">
                    <h2 class="text-2xl font-semibold text-gray-900"><?= $chambre['nom'] ?></h2>
                    <p class="text-gray-500 mt-1"><?= $chambre['type'] ?></p>

                    <div class="mt-4 flex items-center justify-between border-t pt-4">
                        <span class="text-gray-600">Prix par nuit</span>
                        <span class="text-2xl font-bold text-yellow-600">
                            <?= number_format($chambre['prix'], 0, ',', ' ') ?> MGA
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="bg-white border border-gray-200 rounded-xl p-7">

                <form action="/reserver" method="post" id="reservationForm">

                    <input type="hidden" name="chambre_id" value="<?= $chambre['id'] ?>">

                    <!-- Dates -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Date d'arrivée</label>
                            <input type="date" name="date_arrivee" id="date_arrivee" required 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-2xl">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Date de départ</label>
                            <input type="date" name="date_depart" id="date_depart" required 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-2xl">
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre de personnes</label>
                        <select name="nombre_personnes" class="w-full px-4 py-2.5 border border-gray-300 rounded-2xl">
                            <?php for ($i = 1; $i <= ($chambre['capacite_max'] ?? 2); $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> personne<?= $i > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                
                    <div class="mt-6 p-5 bg-yellow-50 border border-yellow-200 rounded-2xl">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-600">Prix total</p>
                                <p id="totalPrice" class="text-3xl font-bold text-yellow-700">0 MGA</p>
                            </div>
                            <div class="text-right text-sm text-gray-500">
                                <span id="nightsCount">0 nuit(s)</span>
                            </div>
                        </div>
                    </div>

                    
                    <button type="submit" 
                            class="mt-6 w-full py-3.5 bg-gray-900 hover:bg-black text-white text-lg font-semibold rounded-2xl transition">
                        Payer et Confirmer la réservation
                    </button>

                </form>
            </div>
        </div>

    </div>
</div>

<script>
    function updatePrice() {
        const arrivee = document.getElementById('date_arrivee').value;
        const depart = document.getElementById('date_depart').value;
        const prixParNuit = <?= $chambre['prix'] ?>;

        if (arrivee && depart) {
            const date1 = new Date(arrivee);
            const date2 = new Date(depart);
            const nights = Math.ceil((date2 - date1) / (1000 * 60 * 60 * 24));

            if (nights > 0) {
                const total = nights * prixParNuit;
                document.getElementById('totalPrice').innerText = total.toLocaleString('fr-FR') + ' MGA';
                document.getElementById('nightsCount').innerText = nights + ' nuit(s)';
            } else {
                document.getElementById('totalPrice').innerText = '0 MGA';
                document.getElementById('nightsCount').innerText = '0 nuit(s)';
            }
        }
    }



    // Récupère les dates occupées depuis le contrôleur (on va les passer)
    const bookedRanges = <?= json_encode($bookedRanges ?? []) ?>;

    function isDateOverlapping(start, end) {
        for (let range of bookedRanges) {
            if (start <= range.date_depart && end >= range.date_arrivee) {
                return true;
            }
        }
        return false;
    }

    document.getElementById('reservationForm').addEventListener('submit', function(e) {
        const arrivee = document.getElementById('date_arrivee').value;
        const depart = document.getElementById('date_depart').value;

        if (arrivee && depart) {
            if (isDateOverlapping(arrivee, depart)) {
                e.preventDefault();
                alert("Ces dates sont déjà réservées. Veuillez choisir d'autres dates.");
            }
        }
    });

    document.getElementById('date_arrivee').addEventListener('change', updatePrice);
    document.getElementById('date_depart').addEventListener('change', updatePrice);
</script>

<?= $this->endSection() ?>