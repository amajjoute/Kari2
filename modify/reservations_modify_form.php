<?php
    require_once __DIR__ . '/../config/db.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kari | Modifier une réservation</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="min-h-screen bg-[#f5f7f5] font-sans text-ink">

    <header class="h-20 bg-white border-b border-gray-100 px-5 md:px-8 flex items-center justify-between">
        <div>
            <p class="text-xs text-gray-400">Kari / Gestion / Réservations</p>
            <h1 class="font-display font-bold text-lg">Espace de gestion</h1>
        </div>

        <div class="w-10 h-10 bg-forest rounded-xl flex items-center justify-center text-white font-bold text-xl">
            K
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-5 md:p-8">

        <div class="mb-8">
            <p class="text-sm text-forest font-semibold">Gestion des réservations</p>

            <h2 class="font-display text-3xl font-extrabold mt-1">
                Modifier une réservation
            </h2>

            <p class="text-gray-400 mt-2">
                Modifiez les informations de la réservation sélectionnée.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8">

            <div class="mb-6">
                <h3 class="font-display font-bold text-lg">
                    Informations de la réservation
                </h3>

                <p class="text-sm text-gray-400 mt-1">
                    Modifiez les champs souhaités.
                </p>
            </div>

            <form method="POST" class="space-y-5">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">Client</label>
                        <select name="client_id" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                            <option value="">Sélectionner un client</option>
                            <option value="1">Ahmed Benali</option>
                            <option value="2">Youssef Amrani</option>
                            <option value="3">Salma Alaoui</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Véhicule</label>
                        <select name="vehicule_id" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                            <option value="">Sélectionner un véhicule</option>
                            <option value="1">Dacia Logan - 12345-A-1</option>
                            <option value="2">Renault Clio - 23456-B-2</option>
                            <option value="3">Peugeot 208 - 34567-C-3</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Date de début</label>
                        <input type="date" name="datedebut" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Date de fin</label>
                        <input type="date" name="datefin" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Prix par jour appliqué (centimes)</label>
                        <input type="number" name="prixtotal" min="0" step="1" placeholder="Ex : 25000" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Caution (centimes)</label>
                        <input type="number" name="caution" min="0" step="1" placeholder="Ex : 50000" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Statut</label>
                        <select name="statut" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">
                            <option value="en_attente">En attente</option>
                            <option value="confirmee">Confirmée</option>
                            <option value="en_cours">En cours</option>
                            <option value="terminee">Terminée</option>
                            <option value="annulee">Annulée</option>
                        </select>
                    </div>

                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-gray-100">

                    <a href="/kari2/index.php#reservations"
                        class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold text-center hover:bg-gray-50 transition">
                        Annuler
                    </a>

                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-forest text-white font-semibold hover:bg-[#164735] transition">
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
