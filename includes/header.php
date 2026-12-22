<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<body class="min-h-screen bg-[#f5f7f4] font-sans text-ink antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[250px_1fr]">
      <aside class="bg-ink px-5 py-6 text-white lg:flex lg:min-h-screen lg:flex-col">
        <div class="flex items-center justify-between">
          <a href="./index.html" class="flex items-center gap-3" aria-label="Routia, retour au site">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-lime font-display text-lg font-extrabold text-forest">K!</span>
            <span>
              <span class="block font-display text-lg font-extrabold">KARI</span>
              <span class="block text-xs text-white/50">Gestion de flotte</span>
            </span>
          </a>
          <button
            id="menu-toggle"
            type="button"
            class="grid h-10 w-10 place-items-center rounded-xl border border-white/15 text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-lime lg:hidden"
            aria-label="Ouvrir le menu"
            aria-expanded="false"
            aria-controls="dashboard-nav"
          >
            <svg data-menu-icon="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
            <svg data-menu-icon="close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
        </div>

        <p class="mb-3 mt-8 hidden text-[10px] font-bold uppercase tracking-[0.18em] text-white/40 lg:block">Menu</p>
        <nav id="dashboard-nav" class="mt-4 hidden grid-cols-2 gap-2 lg:mt-0 lg:flex lg:flex-col" aria-label="Navigation du tableau de bord">
          <a href="#overview" class="flex items-center gap-2 rounded-xl bg-white/10 px-3 py-3 text-sm font-bold text-white">
            <span aria-hidden="true">▦</span> Vue d’ensemble
          </a>
          <a href="#fleet" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">◉</span> Parc automobile
          </a>
          <a href="#reservations" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">▤</span> Réservations
          </a>
          <a href="#maintenance" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">⚙</span> Entretiens
          </a>
          <a href="#admin-actions" class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">
            <span aria-hidden="true">＋</span> Administration
          </a>
        </nav>

        <div class="mt-auto hidden rounded-2xl border border-white/10 bg-white/[0.04] p-4 lg:block">
          <p class="text-xs font-bold text-lime">Mode local</p>
          <p class="mt-2 text-xs leading-5 text-white/55">Les ajouts sont conservés dans ce navigateur, sans synchronisation serveur.</p>
        </div>
      </aside>
</body>
</html>