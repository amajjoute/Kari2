<?php

require_once __DIR__ . '/config/db.php';

require_once __DIR__ . '/pages_functions/dashboard.php';

require_once __DIR__ . '/pages_functions/clients.php';
get_clients_form();
$clients = show_clients_table();
delete_client();

require_once __DIR__ . '/pages_functions/vehicules.php';
get_vehicules_form();
$vehicules = show_vehicules_table();
delete_vehicule();

require_once __DIR__ . '/pages_functions/reservations.php';
get_reservation_form();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kari est une application de gestion de location de voitures. Gérez vos clients, véhicules, réservations, paiements et entretiens depuis une seule plateforme.">

    <title>Kari | Gestion de location</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="./assets/style.css">
</head>

<body class="bg-[#f5f7f5] font-sans text-ink">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-64 bg-white border-r border-gray-100 flex-col fixed inset-y-0 z-30">

        <!-- LOGO -->
        <div class="h-20 flex items-center gap-3 px-7 border-b border-gray-100">
            <div class="w-10 h-10 bg-forest rounded-xl flex items-center justify-center text-white font-bold text-xl">
                K
            </div>

            <div>
                <h1 class="font-display text-xl font-extrabold text-forest">Kari</h1>
                <p class="text-xs text-gray-400">Car Rental Management</p>
            </div>
        </div>

        <!-- NAVIGATION -->
        <div class="px-5 py-7">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">
                Menu principal
            </p>

            <nav class="space-y-2">

                <a href="#dashboard" data-menu-link="dashboard"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-50 text-forest font-semibold hover:bg-gray-50 hover:text-forest transition">
                    Dashboard
                </a>

                <a href="#clients" data-menu-link="clients"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-forest transition">
                    Clients
                </a>

                <a href="#vehicles" data-menu-link="vehicles"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-forest transition">
                    Véhicules
                </a>

                <a href="#reservations" data-menu-link="reservations"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-forest transition">
                    Réservations
                </a>

                <a href="#payments" data-menu-link="payments"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-forest transition">
                    Paiements
                </a>

                <a href="#maintenance" data-menu-link="maintenance"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-forest transition">
                    Entretiens
                </a>

            </nav>
        </div>

        <!-- SIDEBAR FOOTER -->
        <div class="mt-auto p-5">
            <div class="bg-mint rounded-2xl p-4">
                <p class="font-bold text-forest text-sm">Kari Management</p>
                <p class="text-xs text-forest/70 mt-1">Votre agence, mieux organisée.</p>
            </div>
        </div>

    </aside>


    <!-- MAIN -->
    <main class="flex-1 lg:ml-64">

        <!-- TOPBAR -->
        <header class="h-20 bg-white border-b border-gray-100 px-5 md:px-8 flex items-center justify-between sticky top-0 z-20">

            <div>
                <p class="text-xs text-gray-400">Kari / Gestion</p>
                <h2 class="font-display font-bold text-lg">Espace de gestion</h2>
            </div>

        </header>


        <div class="p-5 md:p-8 space-y-12">

            <!-- DASHBOARD -->
            <section id="dashboard" class="scroll-mt-28">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">

                    <div>
                        <p class="text-sm text-forest font-semibold">Vue d'ensemble</p>
                        <h1 class="font-display text-3xl font-extrabold mt-1">Tableau de bord</h1>
                        <p class="text-gray-400 mt-2">Voici la situation de votre agence aujourd'hui.</p>
                    </div>

                    <a href="#reservations" class="bg-forest text-white px-5 py-3 rounded-xl font-semibold hover:bg-[#164735] transition text-center">
                        + Nouvelle réservation
                    </a>

                </div>


                <!-- STATISTICS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

                    <div class="bg-white p-6 rounded-2xl border border-gray-100">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-400">Total clients</p>
                        </div>
                        <h2 class="font-display text-3xl font-extrabold mt-4"><?= e((string) total_clients()) ?></h2>
                        <p class="text-xs text-gray-400 mt-2">Clients enregistrés</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-400">Véhicules disponibles</p>
                        </div>
                        <h2 class="font-display text-3xl font-extrabold mt-4"><?= e((string) vehicules()) ?></h2>
                        <p class="text-xs text-gray-400 mt-2">Sur <?= e((string) vehicules_disponibles()) ?> véhicules</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-400">Réservations actives</p>
                        </div>
                        <h2 class="font-display text-3xl font-extrabold mt-4"><?= e((string) reservations_actives()) ?></h2>
                        <p class="text-xs text-orange-500 mt-2"><?= e((string) en_attente()) ?> en attente</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-400">Paiements reçus</p>
                        </div>
                        <h2 class="font-display text-3xl font-extrabold mt-4"><?= e((string) total_payment()) ?></h2>
                        <p class="text-xs text-gray-400 mt-2">MAD · Données fictives</p>
                    </div>

                </div>


                <!-- RECENT RESERVATIONS -->
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">

                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h2 class="font-display font-bold text-lg">Réservations récentes</h2>
                            <p class="text-sm text-gray-400 mt-1">Suivi des dernières opérations</p>
                        </div>

                        <a href="#reservations" class="text-sm text-forest font-semibold">
                            Voir tout →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-gray-50 text-gray-400">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Client</th>
                                    <th class="px-6 py-4 font-semibold">Véhicule</th>
                                    <th class="px-6 py-4 font-semibold">Début</th>
                                    <th class="px-6 py-4 font-semibold">Fin</th>
                                    <th class="px-6 py-4 font-semibold">Statut</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <td class="px-6 py-4 font-semibold">Client #001</td>
                                    <td class="px-6 py-4">Dacia Logan</td>
                                    <td class="px-6 py-4">2026-12-20</td>
                                    <td class="px-6 py-4">2026-12-24</td>
                                    <td class="px-6 py-4">
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">Confirmée</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="px-6 py-4 font-semibold">Client #002</td>
                                    <td class="px-6 py-4">Renault Clio</td>
                                    <td class="px-6 py-4">2026-12-21</td>
                                    <td class="px-6 py-4">2026-12-25</td>
                                    <td class="px-6 py-4">
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">En attente</span>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>

                </div>

            </section>


            <!-- CLIENTS -->
            <section id="clients" class="scroll-mt-28">

                <div class="mb-6">
                    <p class="text-sm text-forest font-semibold">Gestion des clients</p>
                    <h2 class="font-display text-2xl font-extrabold mt-1">Clients</h2>
                    <p class="text-sm text-gray-400 mt-2">Ajouter, modifier, rechercher et supprimer des clients.</p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                    <!-- CLIENT FORM -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6">

                        <h3 class="font-display font-bold text-lg mb-5">Ajouter un client</h3>

                        <form method="POST" action="/kari2/index.php#clients">
                            <div class="space-y-4">

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Nom</label>
                                    <input type="text" name="nom" minlength="2" maxlength="40" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Prenom</label>
                                    <input type="text" name="prenom" minlength="2" maxlength="40" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Téléphone</label>
                                    <input type="tel" name="tel" pattern="06[0-9]{8}" placeholder="06XXXXXXXX" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Adresse e-mail</label>
                                    <input
                                        type="email"
                                        name="email"
                                        maxlength="100"
                                        placeholder="Ex : client@example.com"
                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Ville</label>
                                    <input
                                        type="text"
                                        name="ville"
                                        minlength="2"
                                        maxlength="50"
                                        placeholder="Ex : Nador"
                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Date d'obtention du permis</label>
                                    <input
                                        type="date"
                                        name="date_permis"
                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                                    >
                                </div>

                                <button type="submit" name="add_client" class="w-full bg-forest text-white rounded-xl py-3 font-semibold hover:bg-[#164735] transition">
                                    Ajouter le client
                                </button>

                            </div>
                        </form>
                    </div>


                    <!-- CLIENT TABLE -->
                    <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden">
                        <?php if (($_GET['error'] ?? '') === 'client_has_reservations'): ?>
                            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-4">
                                Impossible de supprimer ce client : il possède déjà des réservations.
                            </div>
                            <a href="/kari2/index.php#clients"
                                class="text-red-700 font-semibold underline">
                                Fermer
                            </a>
                        <?php endif; ?>
                        <div class="p-6 flex flex-col sm:flex-row gap-3 justify-between">

                            <div>
                                <h3 class="font-display font-bold text-lg">Liste des clients</h3>
                                <p class="text-sm text-gray-400 mt-1">Clients enregistrés dans le système</p>
                            </div>

                            <form method="GET" action="" class="flex gap-2">
                                <input type="search" name="search" placeholder="Rechercher..." class="border border-gray-200 rounded-xl px-4 py-2 text-sm outline-none focus:border-forest">
                                <button type="submit" class="bg-forest text-white px-4 rounded-xl text-sm">Chercher</button>
                            </form>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-50 text-gray-400">
                                    <tr>
                                        <th class="px-6 py-4">Nom</th>
                                        <th class="px-6 py-4">Prenom</th>
                                        <th class="px-6 py-4">Téléphone</th>
                                        <th class="px-6 py-4">Adresse e-mail</th>
                                        <th class="px-6 py-4">Ville</th>
                                        <th class="px-6 py-4">Date d'obtention du permis</th>
                                        <th class="px-6 py-4">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach($clients as $client): ?>
                                        <tr>
                                            <td class="px-6 py-4 font-semibold"><?= e($client['nom']) ?></td>
                                            <td class="px-6 py-4 font-semibold"><?= e($client['prenom']) ?></td>
                                            <td class="px-6 py-4"><?= e($client['tel']) ?></td>
                                            <td class="px-6 py-4"><?= e($client['email']) ?></td>
                                            <td class="px-6 py-4"><?= e($client['ville']) ?></td>
                                            <td class="px-6 py-4"><?= e($client['date_permis']) ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <a href="/kari2/modify/clients_modify_form.php?edit=<?= (int) $client['client_id'] ?>#clients" class="text-forest font-semibold mr-3">Modifier</a>
                                                <form method="POST" action="/kari2/index.php" class="inline">
                                                    <input
                                                        type="hidden"
                                                        name="client_id"
                                                        value="<?= (int) $client['client_id'] ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        name="delete_client"
                                                        class="text-red-500 font-semibold"
                                                    >
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </section>


            <!-- VEHICLES -->
            <section id="vehicles" class="scroll-mt-28">

                <div class="mb-6">
                    <p class="text-sm text-forest font-semibold">Gestion du parc automobile</p>
                    <h2 class="font-display text-2xl font-extrabold mt-1">Véhicules</h2>
                    <p class="text-sm text-gray-400 mt-2">Gérer les véhicules et leur disponibilité.</p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                    <!-- VEHICLE FORM -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6">

                        <h3 class="font-display font-bold text-lg mb-5">Ajouter un véhicule</h3>

                        <form method="POST" action="/kari2/index.php#vehicles" class="space-y-4">

                            <div>
                                <label class="block text-sm font-semibold mb-2">Marque</label>
                                <input type="text" name="marque" placeholder="Ex : Dacia" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Modèle</label>
                                <input type="text" name="modele" placeholder="Ex : Logan" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Année</label>
                                <input type="number" name="annee" min="1900" max="<?= date('Y') ?>" placeholder="Ex : 2016" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Carburant</label>
                                <input type="text" name="carburant" placeholder="Ex : diesel" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Couleur</label>
                                <input type="text" name="couleur" placeholder="Ex : Noir" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Immatriculation</label>
                                <input type="text" name="immatriculation" placeholder="12345-A-6" pattern="[0-9]{1,5}-[A-Z]-[0-9]" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Prix par jour (centimes)</label>
                                <input type="number" name="prixjour" min="20000" max="80000" placeholder="Ex : 25000" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Kilométrage</label>
                                <input type="number" name="kilometrage" min="0" placeholder="Ex : 85000" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <button type="submit" name="add_vehicule" class="w-full bg-forest text-white rounded-xl py-3 font-semibold">
                                Ajouter le véhicule
                            </button>

                        </form>

                    </div>


                    <!-- VEHICLE TABLE -->
                    <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden">

                        <?php if (($_GET['error'] ?? '') === 'vehicule_has_reservations'): ?>
                            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-4">
                                Impossible de supprimer cette vehicule : il possède déjà des réservations.
                            </div>
                            <a href="/kari2/index.php#vehicles"
                                class="text-red-700 font-semibold underline">
                                Fermer
                            </a>
                        <?php endif; ?>

                        <div class="p-6">
                            <h3 class="font-display font-bold text-lg">Parc automobile</h3>
                            <p class="text-sm text-gray-400 mt-1">Liste des véhicules enregistrés</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">

                                <thead class="bg-gray-50 text-gray-400">
                                    <tr>
                                        <th class="px-6 py-4">Véhicule</th>
                                        <th class="px-6 py-4">Modèle</th>
                                        <th class="px-6 py-4">Immatriculation</th>
                                        <th class="px-6 py-4">Prix / jour</th>
                                        <th class="px-6 py-4">Kilométrage</th>
                                        <th class="px-6 py-4">Année</th>
                                        <th class="px-6 py-4">Carburant</th>
                                        <th class="px-6 py-4">Couleur</th>
                                        <th class="px-6 py-4">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach($vehicules as $vehicule): ?>
                                        <tr>
                                            <td class="px-6 py-4 font-semibold"><?= e($vehicule['marque']) ?></td>
                                            <td class="px-6 py-4"><?= e($vehicule['modele']) ?></td>
                                            <td class="px-6 py-4"><?= e($vehicule['immatriculation']) ?></td>
                                            <td class="px-6 py-4"><?= e($vehicule['prix_par_jour']) ?></td>
                                            <td class="px-6 py-4"><?= e($vehicule['kilometrage']) ?></td>
                                            <td class="px-6 py-4"><?= e($vehicule['annee']) ?></td>
                                            <td class="px-6 py-4"><?= e($vehicule['carburant']) ?></td>
                                            <td class="px-6 py-4"><?= e($vehicule['couleur']) ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <a href="/kari2/modify/vehicules_modify_form.php?edit=<?= (int) $vehicule['vehicule_id'] ?>#vehicles" class="text-forest font-semibold mr-3">Modifier</a>
                                                <form method="POST" action="/kari2/index.php" class="inline">
                                                    <input
                                                        type="hidden"
                                                        name="vehicule_id"
                                                        value="<?= (int) $vehicule['vehicule_id'] ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        name="delete_vehicule"
                                                        class="text-red-500 font-semibold"
                                                    >
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

            </section>


            <!-- RESERVATIONS -->
            <section id="reservations" class="scroll-mt-28">

                <div class="mb-6">
                    <p class="text-sm text-forest font-semibold">Gestion des locations</p>
                    <h2 class="font-display text-2xl font-extrabold mt-1">Réservations</h2>
                    <p class="text-sm text-gray-400 mt-2">Créer des réservations et suivre leur statut.</p>
                </div>


                <!-- RESERVATION FORM -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">

                    <h3 class="font-display font-bold text-lg mb-5">Nouvelle réservation</h3>

                    <form method="POST" action="/kari2/index.php#reservations" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">Client</label>
                            <select name="client_id" class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                                <option value="">Sélectionner un client</option>
                                <?php foreach($clients as $client): ?>
                                    <option value="<?= e((int) $client['client_id']) ?>"><?= e($client['nom']) ?> <?= e($client['prenom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Véhicule</label>
                            <select name="vehicule_id" class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                                <option value="">Sélectionner un véhicule</option>
                                <?php foreach($vehicules as $vehicule): ?>
                                    <option value="<?= (int) $vehicule['vehicule_id'] ?>"><?= e($vehicule['marque']) ?> <?= e($vehicule['modele']) ?> - <?= e($vehicule['immatriculation']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Date de début</label>
                            <input type="date" name="datedebut" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Date de fin</label>
                            <input type="date" name="datefin" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Prix total (centimes)</label>
                            <input type="number" name="prixtotal" min="0" placeholder="Ex : 100000" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Caution (centimes)</label>
                            <input type="number" name="caution" min="0" placeholder="Ex : 50000" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Statut</label>
                            <select name="statut" class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                                <option value="en_attente">En attente</option>
                                <option value="confirmee">Confirmée</option>
                                <option value="en_cours">En cours</option>
                                <option value="terminee">Terminée</option>
                                <option value="annulee">Annulée</option>
                            </select>
                        </div>

                        <div class="md:col-span-2 xl:col-span-3">
                            <button type="submit" name="add_reservation" class="bg-forest text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#164735] transition">
                                Créer la réservation
                            </button>
                        </div>

                    </form>

                </div>


                <!-- RESERVATION TABLE -->
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">

                    <div class="p-6">
                        <h3 class="font-display font-bold text-lg">Toutes les réservations</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-gray-50 text-gray-400">
                                <tr>
                                    <th class="px-6 py-4">Client</th>
                                    <th class="px-6 py-4">Véhicule</th>
                                    <th class="px-6 py-4">Période</th>
                                    <th class="px-6 py-4">Prix total</th>
                                    <th class="px-6 py-4">Statut</th>
                                    <th class="px-6 py-4">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <td class="px-6 py-4 font-semibold">Client #001</td>
                                    <td class="px-6 py-4">Dacia Logan</td>
                                    <td class="px-6 py-4">20/12 → 24/12</td>
                                    <td class="px-6 py-4">100000</td>
                                    <td class="px-6 py-4">
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Confirmée</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button type="button" class="text-forest font-semibold">Modifier</button>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>

                </div>

            </section>


            <!-- PAYMENTS -->
            <section id="payments" class="scroll-mt-28">

                <div class="mb-6">
                    <p class="text-sm text-forest font-semibold">Suivi financier</p>
                    <h2 class="font-display text-2xl font-extrabold mt-1">Paiements</h2>
                    <p class="text-sm text-gray-400 mt-2">Enregistrer et consulter les paiements des réservations.</p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                    <!-- PAYMENT FORM -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6">

                        <h3 class="font-display font-bold text-lg mb-5">Enregistrer un paiement</h3>

                        <form method="POST" action="" class="space-y-4">

                            <div>
                                <label class="block text-sm font-semibold mb-2">Réservation</label>
                                <select name="reservation_id" class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                                    <option value="">Sélectionner une réservation</option>
                                    <option value="1">Client #001 - Dacia Logan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Montant (centimes)</label>
                                <input type="number" name="montant" min="1" placeholder="Ex : 50000" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Date du paiement</label>
                                <input type="date" name="datepaiement" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Mode de paiement</label>
                                <select name="mode" class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                                    <option value="especes">Espèces</option>
                                    <option value="carte">Carte</option>
                                    <option value="virement">Virement</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-forest text-white rounded-xl py-3 font-semibold">
                                Enregistrer le paiement
                            </button>

                        </form>

                    </div>


                    <!-- PAYMENT TABLE -->
                    <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden">

                        <div class="p-6">
                            <h3 class="font-display font-bold text-lg">Historique des paiements</h3>
                            <p class="text-sm text-gray-400 mt-1">Tous les paiements enregistrés</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">

                                <thead class="bg-gray-50 text-gray-400">
                                    <tr>
                                        <th class="px-6 py-4">Réservation</th>
                                        <th class="px-6 py-4">Montant</th>
                                        <th class="px-6 py-4">Date</th>
                                        <th class="px-6 py-4">Mode</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    <tr>
                                        <td class="px-6 py-4 font-semibold">Client #001 - Dacia Logan</td>
                                        <td class="px-6 py-4">50000</td>
                                        <td class="px-6 py-4">2026-12-20</td>
                                        <td class="px-6 py-4">Espèces</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>

            </section>


            <!-- MAINTENANCE -->
            <section id="maintenance" class="scroll-mt-28">

                <div class="mb-6">
                    <p class="text-sm text-forest font-semibold">Suivi technique</p>
                    <h2 class="font-display text-2xl font-extrabold mt-1">Entretiens</h2>
                    <p class="text-sm text-gray-400 mt-2">Gérer les interventions et les coûts d'entretien des véhicules.</p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                    <!-- MAINTENANCE FORM -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6">

                        <h3 class="font-display font-bold text-lg mb-5">Ajouter un entretien</h3>

                        <form method="POST" action="" class="space-y-4">

                            <div>
                                <label class="block text-sm font-semibold mb-2">Véhicule</label>
                                <select name="vehicule_id" class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                                    <option value="">Sélectionner un véhicule</option>
                                    <option value="1">Dacia Logan - 12345-A-6</option>
                                    <option value="2">Renault Clio - 23456-B-7</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Type d'entretien</label>
                                <input type="text" name="type" placeholder="Ex : Vidange, réparation..." class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Date</label>
                                <input type="date" name="dateentretien" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Coût (centimes)</label>
                                <input type="number" name="cout" min="0" placeholder="Ex : 15000" class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                            </div>

                            <button type="submit" class="w-full bg-forest text-white rounded-xl py-3 font-semibold">
                                Ajouter l'entretien
                            </button>

                        </form>

                    </div>


                    <!-- MAINTENANCE TABLE -->
                    <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden">

                        <div class="p-6">
                            <h3 class="font-display font-bold text-lg">Historique des entretiens</h3>
                            <p class="text-sm text-gray-400 mt-1">Historique par véhicule</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">

                                <thead class="bg-gray-50 text-gray-400">
                                    <tr>
                                        <th class="px-6 py-4">Véhicule</th>
                                        <th class="px-6 py-4">Type</th>
                                        <th class="px-6 py-4">Date</th>
                                        <th class="px-6 py-4">Coût</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    <tr>
                                        <td class="px-6 py-4 font-semibold">Dacia Logan</td>
                                        <td class="px-6 py-4">Vidange</td>
                                        <td class="px-6 py-4">2026-12-18</td>
                                        <td class="px-6 py-4">15000</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>

            </section>


            <!-- FOOTER -->
            <footer class="border-t border-gray-200 pt-6 pb-4 flex flex-col sm:flex-row justify-between gap-3 text-sm text-gray-400">
                <p>© 2026 Kari. Gestion de location de voitures.</p>
                <p>Nador, Maroc · Tous droits réservés.</p>
            </footer>

        </div>
    </main>

</div>


<!-- ACTIVE MENU -->
<script>
    const menuLinks = document.querySelectorAll("[data-menu-link]");

    const sections = document.querySelectorAll(
        "#dashboard, #clients, #vehicles, #reservations, #payments, #maintenance"
    );

    const activeClasses = [
        "bg-gray-50",
        "text-forest",
        "font-semibold"
    ];

    function setActiveMenu(sectionId) {
        menuLinks.forEach((link) => {
            link.classList.remove(...activeClasses);

            if (link.dataset.menuLink === sectionId) {
                link.classList.add(...activeClasses);
            }
        });
    }

    menuLinks.forEach((link) => {
        link.addEventListener("click", () => {
            setActiveMenu(link.dataset.menuLink);
        });
    });

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                setActiveMenu(entry.target.id);
            }
        });
    }, {
        rootMargin: "-25% 0px -60% 0px",
        threshold: 0
    });

    sections.forEach((section) => {
        sectionObserver.observe(section);
    });

    setActiveMenu("dashboard");
</script>

</body>
</html>