<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">Ajouter une nouvelle chambre</h1>

    <form action="/admin/rooms/store" method="post" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-3xl p-8">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

           
            <div>
                <label class="block text-sm font-medium mb-1">Numéro de chambre</label>
                <input type="text" name="numero" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

            
            <div>
                <label class="block text-sm font-medium mb-1">Nom de la chambre</label>
                <input type="text" name="nom" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

         
            <div>
                <label class="block text-sm font-medium mb-1">Type de chambre</label>
                <input type="text" name="type" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

            
            <div>
                <label class="block text-sm font-medium mb-1">Prix par nuit (€)</label>
                <input type="number" step="0.01" name="prix" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

            
            <div>
                <label class="block text-sm font-medium mb-1">Nombre maximum de personnes</label>
                <input type="number" name="capacite_max" value="2" required class="w-full px-4 py-3 border rounded-2xl">
            </div>

            
            <div>
                <label class="block text-sm font-medium mb-1">Superficie (m²)</label>
                <input type="number" name="superficie" class="w-full px-4 py-3 border rounded-2xl">
            </div>

        </div>

        
        <div class="mt-6">
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-3 border rounded-2xl"></textarea>
        </div>

     
        <div class="mt-6">
            <label class="block text-sm font-medium mb-2">Images de la chambre (maximum 3)</label>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div>
                        <input type="file" name="image<?= $i ?>" id="image<?= $i ?>" accept="image/*" 
                               class="hidden" onchange="previewImage(this, <?= $i ?>)">
                        
                        <label for="image<?= $i ?>" 
                               class="cursor-pointer block border-2 border-dashed border-gray-300 rounded-2xl p-4 text-center hover:border-yellow-400 transition">
                            <div id="preview<?= $i ?>" class="mb-2">
                                <i class="fas fa-image text-4xl text-gray-400"></i>
                            </div>
                            <span class="text-sm text-gray-500">Image <?= $i ?></span>
                        </label>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <button type="submit" 
                class="mt-8 w-full py-3 bg-gray-900 hover:bg-black text-white font-semibold rounded-2xl">
            Ajouter la chambre
        </button>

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
                img.className = 'w-full h-32 object-cover rounded-xl';
                preview.appendChild(img);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?= $this->endSection() ?>