<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - RadissonBlue</title>
    <link href="/css/output.css" rel="stylesheet">
</head>
<body class="bg-white">

<div class="min-h-screen flex">
    
 
    <div class="hidden lg:flex lg:w-1/2 bg-cover bg-center relative" 
         style="background-image: url('<?= base_url('img/1.png') ?>');">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 p-12 text-white flex flex-col justify-center">
            <h1 class="text-5xl font-bold leading-tight">L'art de recevoir,<br>redéfini.</h1>
            <p class="mt-6 max-w-md text-white/90">
                Accédez à votre espace privilégié et gérez vos réservations dans les établissements les plus prestigieux au monde.
            </p>
        </div>
    </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Bienvenue</h2>
            <p class="text-gray-600 mb-8">Veuillez vous connecter à votre compte client pour continuer.</p>

            <!-- Messages d'erreur -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-6 text-sm">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="post" class="space-y-5">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Adresse E-mail</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Mot de passe</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" class="accent-yellow-600">
                        <span class="text-gray-600">Se souvenir de moi</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 bg-gray-900 hover:bg-black text-white font-semibold rounded-2xl transition">
                    SE CONNECTER
                </button>
            </form>

            <div class="my-6 flex items-center gap-4">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-sm text-gray-500">ou</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <p class="text-center text-sm">
                Nouveau sur Radisson ? 
                <a href="/inscription" class="text-yellow-700 font-medium hover:underline">Créer un compte</a>
            </p>

            <div class="mt-8 text-center">
                <a href="#" onclick="openEmployeeModal()" class="... text-yellow-700 hover:underline">
        Accès Professionnel
    </a>
            </div>
            <!-- ==================== MODAL ACCÈS EMPLOYÉ ==================== -->
<div id="employeeAccessModal" 
     class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[999]">
    
    <div class="bg-white rounded-3xl shadow-xl w-full max-w-md mx-4 p-8">
        
        <!-- Titre -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Accès Professionnel</h2>
            <p class="text-gray-500 mt-2">Veuillez entrer le code d'accès employé</p>
        </div>

        <!-- Formulaire -->
        <form id="accessCodeForm">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Code d'accès</label>
                <input type="password" id="accessCode" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-400"
                       placeholder="Entrez le code">
            </div>

            <!-- Message d'erreur -->
            <div id="codeError" class="hidden text-red-600 text-sm mb-4">
                Code incorrect. Veuillez réessayer.
            </div>

            <!-- Bouton Vérifier -->
            <button type="button" onclick="verifyAccessCode()"
                    class="w-full py-3 bg-gray-900 hover:bg-black text-white font-semibold rounded-2xl mb-3">
                Vérifier le code
            </button>

            <!-- Bouton Accéder (caché par défaut) -->
            <button type="button" id="accessButton"
                    onclick="goToAdminLogin()"
                    class="hidden w-full py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded-2xl">
                Accéder au Portail Employé
            </button>
        </form>

        <div class="text-center mt-4">
            <button onclick="closeEmployeeModal()" 
                    class="text-sm text-gray-500 hover:text-gray-700">
                Annuler
            </button>
        </div>

    </div>
</div>

<script>
    // Ouvrir le modal
    function openEmployeeModal() {
        document.getElementById('employeeAccessModal').classList.remove('hidden');
        document.getElementById('employeeAccessModal').classList.add('flex');
        document.getElementById('accessCode').focus();
        // Cacher le bouton Accéder au cas où
        document.getElementById('accessButton').classList.add('hidden');
        document.getElementById('codeError').classList.add('hidden');
    }

    // Fermer le modal
    function closeEmployeeModal() {
        document.getElementById('employeeAccessModal').classList.remove('flex');
        document.getElementById('employeeAccessModal').classList.add('hidden');
    }

    // Vérifier le code
    function verifyAccessCode() {
        const code = document.getElementById('accessCode').value;
        const errorDiv = document.getElementById('codeError');
        const accessBtn = document.getElementById('accessButton');

        // Code correct (tu peux le changer)
        const correctCode = "RADISSONBLUE";

        if (code === correctCode) {
            errorDiv.classList.add('hidden');
            accessBtn.classList.remove('hidden');
        } else {
            errorDiv.classList.remove('hidden');
            accessBtn.classList.add('hidden');
        }
    }

    // Rediriger vers la page admin
    function goToAdminLogin() {
        window.location.href = "/admin/dashboard";
    }

    // Permet de valider avec la touche Entrée
    document.getElementById('accessCode').addEventListener('keypress', function(e) {
        if (e.key === "Enter") {
            verifyAccessCode();
        }
    });
</script>

        </div>
    </div>

</div>

</body>
</html>