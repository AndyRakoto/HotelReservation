<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - LuxeReserve</title>
    <link href="/css/output.css" rel="stylesheet">
</head>
<body class="bg-white">

<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Créer un compte</h1>
            <p class="text-gray-600 mt-2">Rejoignez LuxeReserve et gérez vos réservations en toute simplicité.</p>
        </div>

        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-6 text-sm">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="/inscription" method="post" class="space-y-5">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Prénom</label>
                    <input type="text" name="prenom" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom</label>
                    <input type="text" name="nom" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Adresse E-mail</label>
                <input type="email" name="email" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mot de passe</label>
                <input type="password" name="password" required minlength="6"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone (optionnel)</label>
                <input type="tel" name="telephone"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <button type="submit"
                    class="w-full py-3.5 bg-gray-900 hover:bg-black text-white font-semibold rounded-2xl transition mt-2">
                CRÉER MON COMPTE
            </button>
        </form>

        <p class="text-center text-sm mt-6">
            Vous avez déjà un compte ? 
            <a href="/login" class="text-yellow-700 font-medium hover:underline">Se connecter</a>
        </p>

    </div>
</div>

</body>
</html>