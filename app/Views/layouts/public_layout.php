<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Radisson' ?></title>
    <link href="/css/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-white font-sans">


    <nav class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="/" class="text-2xl font-bold text-gray-900">Radissonblue</a>
                
                
            </div>

            <div class="flex items-center gap-4">
                <button class=" text-white px-5 hover:text-black py-2.5 text-sm font-medium border border-gray-300 rounded-full hover:bg-gray-50 bg-[#1A2B3C]">
                        <a href="/rooms">Reserver Maintenant</a>
                </button>
                
                <?php if (session()->get('estConnectee')): ?>
                    <a href="/mon-compte" class="text-gray-600 hover:text-gray-900">Mon Compte</a>
                    <a href="/logout" class="text-red-600 hover:text-red-700"><i class="fa-solid fa-arrow-right-from-bracket"></i></a>
                <?php else: ?>
                    <a href="/login" class="text-gray-600 hover:text-gray-900">Connexion</a>
                <?php endif; ?>

            </div>
        </div>
    </nav>


    <main>
        <?= $this->renderSection('content') ?>
    </main>


    <footer class="bg-gray-900 text-gray-400 py-10 mt-16">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm">
            &copy; 2026 RadissonBlueHotel. Tous droits reservés.
        </div>
    </footer>

</body>
</html>