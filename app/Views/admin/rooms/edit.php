<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">Modifier la chambre</h1>

    <form action="/admin/rooms/update/<?= $chambre['id'] ?>" method="post" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-3xl p-8">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

           
            <div>
                <label class="block text-sm font-medium mb-1">Numéro de chambre</label>
                <input type="text" name="numero" value="<?= $chambre['numero'] ?>" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

            
            <div>
                <label class="block text-sm font-medium mb-1">Nom de la chambre</label>
                <input type="text" name="nom" value="<?= $chambre['nom'] ?>" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

       
            <div>
                <label class="block text-sm font-medium mb-1">Type de chambre</label>
                <input type="text" name="type" value="<?= $chambre['type'] ?>" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

         
            <div>
                <label class="block text-sm font-medium mb-1">Prix par nuit (€)</label>
                <input type="number" step="0.01" name="prix" value="<?= $chambre['prix'] ?>" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

           
            <div>
                <label class="block text-sm font-medium mb-1">Nombre maximum de personnes</label>
                <input type="number" name="capacite_max" value="<?= $chambre['capacite_max'] ?>" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

            
            <div>
                <label class="block text-sm font-medium mb-1">État de la chambre</label>
                <select name="statut" class="w-full px-4 py-3 border rounded-2xl">
                    <option value="Disponible"   <?= ($chambre['statut'] ?? '') == 'Disponible'   ? 'selected' : '' ?>>Disponible</option>
                    <option value="Occupée"      <?= ($chambre['statut'] ?? '') == 'Occupée'      ? 'selected' : '' ?>>Occupée</option>
                    <option value="Nettoyage"    <?= ($chambre['statut'] ?? '') == 'Nettoyage'    ? 'selected' : '' ?>>Nettoyage</option>
                </select>
            </div>

           
            <div>
                <label class="block text-sm font-medium mb-1">Superficie (m²)</label>
                <input type="number" name="superficie" value="<?= $chambre['superficie'] ?>" class="w-full px-4 py-3 border rounded-2xl">
            </div>

        </div>

       
        <div class="mt-6">
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-3 border rounded-2xl"><?= $chambre['description'] ?></textarea>
        </div>

       
        <div class="mt-6">
            <label class="block text-sm font-medium mb-3">Images actuelles</label>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div>
                        <?php if (!empty($chambre['image' . $i])): ?>
                            <img src="<?= base_url($chambre['image' . $i]) ?>" 
                                 class="w-full h-40 object-cover rounded-2xl border mb-2">
                        <?php else: ?>
                            <div class="w-full h-40 bg-gray-100 rounded-2xl flex items-center justify-center mb-2">
                                <i class="fas fa-image text-4xl text-gray-300"></i>
                            </div>
                        <?php endif; ?>

                        <input type="file" name="image<?= $i ?>" accept="image/*" 
                               class="w-full text-sm" onchange="previewImage(this, <?= $i ?>)">
                        
                        <div id="preview<?= $i ?>" class="mt-2"></div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="flex gap-4 mt-8">
            <a href="/admin/rooms" 
               class="flex-1 text-center py-3 border border-gray-300 rounded-2xl hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" 
                    class="flex-1 py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded-2xl">
                Enregistrer les modifications
            </button>
        </div>

    </form>
</div>

<script>
    function previewImage(input, index) {
        const preview = document.getElementById('preview' + index);
        preview.innerHTML = '';

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-32 object-cover rounded-xl border';
                preview.appendChild(img);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?= $this->endSection() ?>