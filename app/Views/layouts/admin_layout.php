<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'LuxeReserve - Admin' ?></title>
    <link href="/css/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">

<div class="flex h-screen">

 
    <div class="w-64 bg-white border-r border-gray-200 flex flex-col">
        
   
        <div class="px-6 flex justify-center items-center h-16 border-b">
            <h1 class="text-2xl font-b old text-gray-900 text-center">Radisson blue</h1>
        </div>

  
        <div class="px-6 py-4 border-b flex items-center gap-3">
            <img src="<?= base_url('img/admin.png') ?>" class="w-10 h-10 rounded-full" alt="">
            <div>
                <p class="font-semibold text-sm">Admin</p>
                <p class="text-xs text-gray-500">Espace Employee</p>
            </div>
        </div>

   
        <nav class="flex-1 px-3 py-4 space-y-1">
            
            <a href="/admin/dashboard" 
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition 
            <?= (uri_string() == 'admin/dashboard') ? 'bg-yellow-400 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100' ?>">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Statistique</span>
            </a>
            
        
            <a href="/admin/rooms" 
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition 
            <?= (uri_string() == 'admin/rooms' || strpos(uri_string(), 'admin/rooms/') === 0) ? 'bg-yellow-400 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100' ?>">
                <i class="fas fa-bed w-5"></i>
                <span>Gestion de chambre</span>
            </a>

            <a href="/admin/reservations" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-xl <?= (uri_string() == 'admin/reservations' || strpos(uri_string(), 'admin/reservations/') === 0) ? 'bg-yellow-400 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-100' ?>">
                <i class="fas fa-calendar-check w-5"></i>
                <span>Réservations</span>
            </a>
        </nav>




        <div class="p-4 border-t">
            <a href="/logout" class="flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>Se deconnecter</span>
            </a>
        </div>
    </div>

    <div class="flex-1 flex flex-col overflow-hidden">
        
      
        <div class="h-16 bg-white border-b px-8 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-900"><?= $title ?? 'Dashboard' ?></h2>
            </div>
            
            <div class="flex items-center gap-4">
               
                <div class="relative w-80">
                    <input type="text" 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400"
                           placeholder="Rechercher une chambre...">
                    <i class="fas fa-search absolute left-4 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>

        
        <div class="flex-1 overflow-auto p-8">
            <?= $this->renderSection('content') ?>
        </div>

    </div>

</div>

</body>
</html>