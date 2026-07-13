<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Suite Royale Panoramique - LuxeReserve</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Tailwind Configuration -->
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "primary": "#041627",
                      "on-error-container": "#93000a",
                      "background": "#f8f9fa",
                      "inverse-on-surface": "#f0f1f2",
                      "on-tertiary-fixed-variant": "#584326",
                      "tertiary-container": "#38260b",
                      "surface-container-lowest": "#ffffff",
                      "surface-container-highest": "#e1e3e4",
                      "tertiary-fixed": "#feddb5",
                      "surface-container-low": "#f3f4f5",
                      "on-tertiary-container": "#a88c69",
                      "primary-fixed": "#d2e4fb",
                      "outline-variant": "#c4c6cd",
                      "on-secondary-fixed-variant": "#574500",
                      "secondary": "#735c00",
                      "on-primary": "#ffffff",
                      "inverse-surface": "#2e3132",
                      "surface-tint": "#4f6073",
                      "secondary-fixed-dim": "#e9c349",
                      "surface": "#f8f9fa",
                      "on-secondary": "#ffffff",
                      "inverse-primary": "#b7c8de",
                      "on-tertiary": "#ffffff",
                      "surface-bright": "#f8f9fa",
                      "tertiary-fixed-dim": "#e1c29b",
                      "on-surface": "#191c1d",
                      "tertiary": "#211200",
                      "on-tertiary-fixed": "#281802",
                      "error-container": "#ffdad6",
                      "on-primary-container": "#8192a7",
                      "outline": "#74777d",
                      "surface-variant": "#e1e3e4",
                      "primary-container": "#1a2b3c",
                      "on-background": "#191c1d",
                      "surface-container": "#edeeef",
                      "on-surface-variant": "#44474c",
                      "on-primary-fixed-variant": "#38485a",
                      "secondary-fixed": "#ffe088",
                      "surface-container-high": "#e7e8e9",
                      "primary-fixed-dim": "#b7c8de",
                      "surface-dim": "#d9dadb",
                      "on-secondary-container": "#745c00",
                      "error": "#ba1a1a",
                      "on-error": "#ffffff",
                      "on-secondary-fixed": "#241a00",
                      "secondary-container": "#fed65b",
                      "on-primary-fixed": "#0b1d2d"
              },
              "borderRadius": {
                      "DEFAULT": "0.125rem",
                      "lg": "0.25rem",
                      "xl": "0.5rem",
                      "full": "0.75rem"
              },
              "spacing": {
                      "container-max": "1280px",
                      "margin-mobile": "20px",
                      "gutter": "24px",
                      "base": "8px",
                      "margin-desktop": "64px"
              },
              "fontFamily": {
                      "title-lg": [
                              "Inter"
                      ],
                      "label-md": [
                              "Inter"
                      ],
                      "headline-sm": [
                              "Playfair Display"
                      ],
                      "display-lg-mobile": [
                              "Playfair Display"
                      ],
                      "label-sm": [
                              "Inter"
                      ],
                      "headline-md": [
                              "Playfair Display"
                      ],
                      "display-lg": [
                              "Playfair Display"
                      ],
                      "body-md": [
                              "Inter"
                      ],
                      "body-lg": [
                              "Inter"
                      ]
              },
              "fontSize": {
                      "title-lg": [
                              "20px",
                              {
                                      "lineHeight": "28px",
                                      "fontWeight": "600"
                              }
                      ],
                      "label-md": [
                              "14px",
                              {
                                      "lineHeight": "20px",
                                      "letterSpacing": "0.05em",
                                      "fontWeight": "500"
                              }
                      ],
                      "headline-sm": [
                              "24px",
                              {
                                      "lineHeight": "32px",
                                      "fontWeight": "600"
                              }
                      ],
                      "display-lg-mobile": [
                              "32px",
                              {
                                      "lineHeight": "40px",
                                      "letterSpacing": "-0.01em",
                                      "fontWeight": "700"
                              }
                      ],
                      "label-sm": [
                              "12px",
                              {
                                      "lineHeight": "16px",
                                      "fontWeight": "600"
                              }
                      ],
                      "headline-md": [
                              "32px",
                              {
                                      "lineHeight": "42px",
                                      "fontWeight": "600"
                              }
                      ],
                      "display-lg": [
                              "48px",
                              {
                                      "lineHeight": "60px",
                                      "letterSpacing": "-0.02em",
                                      "fontWeight": "700"
                              }
                      ],
                      "body-md": [
                              "16px",
                              {
                                      "lineHeight": "24px",
                                      "fontWeight": "400"
                              }
                      ],
                      "body-lg": [
                              "18px",
                              {
                                      "lineHeight": "28px",
                                      "fontWeight": "400"
                              }
                      ]
              }
            },
          },
        }
    </script>
<style>
        body {
            background-color: #ffffff; /* surface-container-lowest mapped to pure white for crispness */
        }
    </style>
</head>
<body class="font-body-md text-body-md text-on-surface antialiased bg-surface-container-lowest selection:bg-secondary selection:text-on-secondary overflow-x-hidden">
<!-- TopNavBar Shared Component -->
<header class="bg-surface dark:bg-primary-container full-width top-0 sticky z-50 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] shadow-sm dark:bg-primary-container">
<nav class="flex justify-between items-center px-margin-desktop py-4 max-w-container-max mx-auto md:px-margin-desktop px-margin-mobile">
<!-- Brand -->
<div class="font-headline-md text-headline-md text-primary dark:text-secondary-fixed">
                LuxeReserve
            </div>
<!-- Navigation Links (Desktop) -->
<div class="hidden md:flex items-center space-x-gutter font-label-md text-label-md">
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-300 cursor-pointer active:opacity-70" href="#">
                    Hotels
                </a>
<a class="text-secondary dark:text-secondary-fixed border-b-2 border-secondary hover:text-secondary transition-colors duration-300 cursor-pointer active:opacity-70" href="#">
                    Suites
                </a>
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-300 cursor-pointer active:opacity-70" href="#">
                    Offers
                </a>
<a class="text-on-surface-variant dark:text-outline-variant hover:text-secondary transition-colors duration-300 cursor-pointer active:opacity-70" href="#">
                    Experiences
                </a>
</div>
<!-- Actions -->
<div class="hidden md:flex items-center space-x-6">
<a class="font-label-md text-label-md text-on-surface-variant hover:text-secondary transition-colors duration-300" href="#">
                    Mon Compte
                </a>
<a class="font-label-md text-label-md bg-primary text-on-primary px-6 py-3 rounded hover:bg-primary/90 transition-colors" href="#">
                    Booking
                </a>
</div>
<!-- Mobile Menu Icon (Placeholder for interaction) -->
<button class="md:hidden text-primary">
<span class="material-symbols-outlined" style="font-size: 28px;">menu</span>
</button>
</nav>
</header>
<!-- Main Content Canvas -->
<main class="w-full pb-24">
<!-- Bento Grid Image Gallery -->
<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pt-8 pb-12">
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 h-[614px] min-h-[500px]">
<!-- Main Large Image -->
<div class="md:col-span-3 rounded-xl overflow-hidden relative group">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A breathtaking, wide-angle interior photograph of a luxurious hotel suite living area. Floor-to-ceiling windows offer an expansive, bright panoramic view of a modern city skyline under a clear daytime sky. The room features sophisticated minimalist decor with plush white sofas, subtle gold accents, and deep navy blue cushions. The lighting is natural, airy, and high-key, conveying a high-end, serene, and exclusive atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDtXdLWGaWNBaLIBNS6Gb8OZO0I7T8AZfGES57W-6jQ9RVhnW5wVYEDLyjTb6Y12DaWFZtCL0bZPCqtBghF9PZfjd6kI4jy6nlszyE5NuquZZOZYTV3B7y5MbJeQ82GY3iIlR-12bduOquMI2WxozH5YTjXUAQBzQtzG-xXqlzCq12XI-M3hiMT8VkllP6Vj43bzu5NeCfYe07WtJNmrarsNJ_Xg1L5z6M6koOQ7KxP8PIIDFxgPbXINzUvVEPnKUziQ1-2sUphKPl4"/>
</div>
<!-- Secondary Images Stack -->
<div class="hidden md:flex flex-col gap-4 h-full">
<div class="flex-1 rounded-xl overflow-hidden relative group">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A detailed close-up photograph of a lavish, oversized king bed in a bright, modern luxury hotel room. The bedding is pristine, crisp white linen with a neatly folded deep navy blue throw blanket at the foot. Natural light streams in softly, highlighting the elegant textures of the fabric and the minimalist wooden headboard. The mood is tranquil, inviting, and impeccably clean." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAYkea5VvowtnS7Wabw6Usw8G9ZhA6pEao4hpFNNwyYkdlrKV0duEoY7WQVkcLdh2_K6S9s8KzbJClmQtB5yWejbaDDxj4JlyiYhAdPLiXGK3s_Rf_XEqQS7YTZbwqrmX2RQJRouW5g2v0WLVC735BFrt9ZSydpSt-TZKZP39G02qlGniQeRKkBAg3ExlcT8HcWx6GGevvcTeyqyMmsVJnFaCCeTx3TPlZe-uFtN0HcaglYDc17Pkn_Dn0X-Q8iaMOKNhDyDqz8Y_x"/>
</div>
<div class="flex-1 rounded-xl overflow-hidden relative group">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A sophisticated photograph of a high-end spa-like hotel bathroom. A large, freestanding white soaking tub sits prominently against a wall of light grey marble. A minimal gold faucet adds a touch of luxury. Fluffy white towels are neatly stacked on a wooden stool nearby. The lighting is bright and even, creating a pristine, relaxing, and opulent environment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfXaAkp_zeTrifdKM-spxt5aWva2a2NiiEA1m9AyoFt39yQNsAFGF-IkfXKDquY492-rfy_nSfpauZ0Oas0C-D6uC5N3SM76JDgK8w50viipbSIC5Te-_4vyMAYK9ifhqqHa3zo3KpwnkxPqMMjO6-oZwunxkhT6MviinLYCuh_u5eTYwFEsxwPCeQ29VyvYo9QLd8SZhIX5ZEgxpiqYzpeKbX-sgcsR4-bEKLCF60SLrPELGymlcjzdSHddLnJF9_7P0GnYnYS4AK"/>
</div>
</div>
</div>
<div class="flex justify-end mt-4">
<button class="font-label-md text-label-md text-primary flex items-center gap-2 hover:text-secondary transition-colors">
<span class="material-symbols-outlined">grid_view</span>
                    Voir toutes les photos
                </button>
</div>
</section>
<!-- Title & Booking Bar (Sticky-ish behavior on scroll could be added via JS, keeping static for now) -->
<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-16">
<div class="flex flex-col md:flex-row justify-between items-start md:items-end border-b border-surface-variant pb-8">
<div class="max-w-2xl">
<h1 class="font-display-lg text-display-lg text-primary mb-2 hidden md:block">Suite Royale Panoramique</h1>
<h1 class="font-display-lg-mobile text-display-lg-mobile text-primary mb-2 md:hidden">Suite Royale Panoramique</h1>
<div class="flex items-center gap-2 text-on-surface-variant font-body-md text-body-md">
<span class="material-symbols-outlined" style="font-size: 18px;">location_on</span>
<span>Dernier étage, Aile Sud</span>
</div>
</div>
<div class="mt-6 md:mt-0 flex flex-col md:items-end">
<div class="text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider mb-1">À partir de</div>
<div class="flex items-baseline gap-1 mb-4">
<span class="font-headline-md text-headline-md text-primary">2 500 MGA</span>
<span class="font-body-md text-body-md text-on-surface-variant">/ nuit</span>
</div>
<button class="bg-primary text-on-primary font-label-md text-label-md px-8 py-4 w-full md:w-auto hover:bg-primary/90 transition-colors shadow-[0px_10px_30px_rgba(0,0,0,0.08)]">
                        Réserver cette suite
                    </button>
</div>
</div>
</section>
<!-- Main Content Layout (Description + Sidebar) -->
<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-24">
<!-- Left Column: Description & Amenities -->
<div class="lg:col-span-8 space-y-16">
<!-- Description -->
<div>
<h2 class="font-headline-sm text-headline-sm text-primary mb-6">L'Élégance au Sommet</h2>
<div class="font-body-lg text-body-lg text-on-surface-variant space-y-6 leading-relaxed">
<p>
                            Suspendue entre ciel et ville, la Suite Royale Panoramique offre une expérience d'immersion totale dans le luxe contemporain. Conçue pour les voyageurs les plus exigeants, cette résidence éphémère dévoile des espaces de vie aux volumes généreux, baignés d'une lumière naturelle éblouissante grâce à ses immenses baies vitrées.
                        </p>
<p>
                            Chaque détail a été pensé pour cultiver une atmosphère de sérénité absolue. Du mobilier sur-mesure aux teintes marines et dorées, jusqu'aux finitions en marbre rare, l'esthétique minimaliste sophistiquée s'efface pour laisser place à la vue imprenable qui s'offre à vous. Laissez-vous séduire par un havre de paix où l'excellence du service LuxeReserve se conjugue à la perfection architecturale.
                        </p>
</div>
</div>
<!-- Amenities Grid -->
<div>
<h2 class="font-headline-sm text-headline-sm text-primary mb-8">Équipements &amp; Privilèges</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
<div class="flex flex-col items-center justify-center p-6 bg-surface-container-low rounded-xl text-center hover:shadow-[0px_4px_20px_rgba(0,0,0,0.05)] transition-shadow">
<span class="material-symbols-outlined text-secondary mb-3" style="font-size: 32px; font-variation-settings: 'FILL' 0;">wifi</span>
<span class="font-label-md text-label-md text-primary">Wi-Fi Premium</span>
</div>
<div class="flex flex-col items-center justify-center p-6 bg-surface-container-low rounded-xl text-center hover:shadow-[0px_4px_20px_rgba(0,0,0,0.05)] transition-shadow">
<span class="material-symbols-outlined text-secondary mb-3" style="font-size: 32px; font-variation-settings: 'FILL' 0;">hot_tub</span>
<span class="font-label-md text-label-md text-primary">Spa Privé</span>
</div>
<div class="flex flex-col items-center justify-center p-6 bg-surface-container-low rounded-xl text-center hover:shadow-[0px_4px_20px_rgba(0,0,0,0.05)] transition-shadow">
<span class="material-symbols-outlined text-secondary mb-3" style="font-size: 32px; font-variation-settings: 'FILL' 0;">person</span>
<span class="font-label-md text-label-md text-primary">Majordome 24/7</span>
</div>
<div class="flex flex-col items-center justify-center p-6 bg-surface-container-low rounded-xl text-center hover:shadow-[0px_4px_20px_rgba(0,0,0,0.05)] transition-shadow">
<span class="material-symbols-outlined text-secondary mb-3" style="font-size: 32px; font-variation-settings: 'FILL' 0;">local_bar</span>
<span class="font-label-md text-label-md text-primary">Mini-bar Offert</span>
</div>
</div>
</div>
</div>
<!-- Right Column: Key Details Card -->
<div class="lg:col-span-4">
<div class="bg-surface-container-lowest border border-surface-variant p-8 shadow-[0px_10px_30px_rgba(0,0,0,0.08)] sticky top-32">
<h3 class="font-title-lg text-title-lg text-primary mb-6">Caractéristiques</h3>
<ul class="space-y-4 font-body-md text-body-md text-on-surface-variant">
<li class="flex items-center gap-4 border-b border-surface-variant pb-4">
<span class="material-symbols-outlined text-primary">group</span>
<span>Jusqu'à 4 personnes</span>
</li>
<li class="flex items-center gap-4 border-b border-surface-variant pb-4">
<span class="material-symbols-outlined text-primary">square_foot</span>
<span>150 m² de superficie</span>
</li>
<li class="flex items-center gap-4 border-b border-surface-variant pb-4">
<span class="material-symbols-outlined text-primary">bed</span>
<span>1 Lit King, 1 Canapé-lit</span>
</li>
<li class="flex items-center gap-4 pb-2">
<span class="material-symbols-outlined text-primary">balcony</span>
<span>Terrasse Panoramique</span>
</li>
</ul>
</div>
</div>
</section>
<!-- Reviews Section -->
<section class="bg-surface-container-low py-20">
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
<div class="flex justify-between items-end mb-12">
<h2 class="font-headline-md text-headline-md text-primary">Avis de nos clients</h2>
<a class="hidden md:flex font-label-md text-label-md text-secondary border border-secondary px-6 py-2 hover:bg-secondary/5 transition-colors" href="#">Lire tous les avis</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<!-- Review Card 1 -->
<div class="bg-surface-container-lowest p-8 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] rounded-xl">
<div class="flex items-center gap-1 text-secondary mb-4">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<h4 class="font-title-lg text-title-lg text-primary mb-2">Un séjour inoubliable</h4>
<p class="font-body-md text-body-md text-on-surface-variant mb-6">"La vue depuis cette suite est tout simplement à couper le souffle. Le service du majordome a été d'une discrétion et d'une efficacité remarquables. L'esthétique de la chambre correspond parfaitement au prestige de l'établissement."</p>
<div class="font-label-sm text-label-sm text-outline uppercase tracking-wide">
                            Sophie M. - Octobre 2023
                        </div>
</div>
<!-- Review Card 2 -->
<div class="bg-surface-container-lowest p-8 shadow-[0px_4px_20px_rgba(0,0,0,0.05)] rounded-xl">
<div class="flex items-center gap-1 text-secondary mb-4">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<h4 class="font-title-lg text-title-lg text-primary mb-2">L'excellence à l'état pur</h4>
<p class="font-body-md text-body-md text-on-surface-variant mb-6">"Chaque détail est soigné. Le spa privé offre un moment de détente exclusif après une journée en ville. La literie est exceptionnelle. Nous reviendrons sans hésiter pour revivre cette expérience hors du temps."</p>
<div class="font-label-sm text-label-sm text-outline uppercase tracking-wide">
                            Jean-Marc T. - Septembre 2023
                        </div>
</div>
</div>
<a class="md:hidden mt-8 inline-flex justify-center w-full font-label-md text-label-md text-secondary border border-secondary px-6 py-3 hover:bg-secondary/5 transition-colors" href="#">Lire tous les avis</a>
</div>
</section>
</main>
<!-- Footer Shared Component -->
<footer class="bg-surface-container-low dark:bg-primary-container full-width w-full py-12 px-margin-desktop border-t border-outline-variant md:px-margin-desktop px-margin-mobile">
<div class="max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
<div class="font-title-lg text-title-lg text-primary dark:text-secondary-fixed">
                LuxeReserve
            </div>
<nav class="flex flex-wrap justify-center gap-6 font-label-sm text-label-sm">
<a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Mentions Légales</a>
<a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Confidentialité</a>
<a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Contact</a>
<a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Presse</a>
</nav>
<div class="font-label-sm text-label-sm text-on-surface-variant text-center md:text-right">
                © 2024 LuxeReserve. Excellence in Hospitality.
            </div>
</div>
</footer>
</body></html>