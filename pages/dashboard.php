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
    <main id="overview" class="min-w-0 px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-ink/50">Bonjour, bienvenue dans votre espace</p>
                <h1 class="mt-1 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Tableau de bord</h1>
            </div>
            <div class="flex items-center gap-3">
                <p id="today-label" class="text-sm font-semibold text-ink/60"></p>
            </div>
            </header>

            <section class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-5" aria-label="Indicateurs clés">
            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                <p class="text-sm font-semibold text-ink/55">Véhicules au total</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-mint text-forest" aria-hidden="true">◉</span>
                </div>
                <p id="fleet-count" class="mt-4 font-display text-3xl font-extrabold">—</p>
                <p class="mt-1 text-xs text-ink/45">Dans le parc automobile</p>
            </article>
            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                <p class="text-sm font-semibold text-ink/55">Disponibles aujourd’hui</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#e8f5e9] text-[#388e55]" aria-hidden="true">✓</span>
                </div>
                <p id="available-count" class="mt-4 font-display text-3xl font-extrabold">—</p>
                <p class="mt-1 text-xs text-ink/45">Selon les réservations et entretiens</p>
            </article>
            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                <p class="text-sm font-semibold text-ink/55">Locations actives</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#fff3df] text-[#b57b1a]" aria-hidden="true">↗</span>
                </div>
                <p id="active-count" class="mt-4 font-display text-3xl font-extrabold">—</p>
                <p class="mt-1 text-xs text-ink/45">En cours ou prévues aujourd’hui</p>
            </article>
            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                <p class="text-sm font-semibold text-ink/55">Reservations</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#e8f0ff] text-[#4265a7]" aria-hidden="true">◎</span>
                </div>
                <p id="client-count" class="mt-4 font-display text-3xl font-extrabold">—</p>
                <p class="mt-1 text-xs text-ink/45">Après rapprochement du doublon</p>
            </article>
            <article class="rounded-2xl border border-black/[0.05] bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                <p class="text-sm font-semibold text-ink/55">Paiements enregistrés</p>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f0eafe] text-[#7752b5]" aria-hidden="true">DH</span>
                </div>
                <p id="payment-total" class="mt-4 font-display text-3xl font-extrabold">—</p>
                <p class="mt-1 text-xs text-ink/45">Somme des montants numériques</p>
            </article>
            </section>
    </main>
</body>
</html>