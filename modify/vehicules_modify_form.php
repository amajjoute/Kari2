
<?php

use const Dom\VALIDATION_ERR;

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/vehicules.php';

$id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit("Identifiant du véhicule invalide.");
}

$vehicule = get_vehicule_by_id($id);

if (!$vehicule) {
    http_response_code(404);
    exit("Véhicule introuvable.");
}

$error = '';

$formData = $vehicule;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_vehicule'])) {
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $annee = trim($_POST['annee'] ?? '');
    $carburant = trim($_POST['carburant'] ?? '');
    $couleur = trim($_POST['couleur'] ?? '');
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $prixjour = trim($_POST['prixjour'] ?? '');
    $kilometrage = trim($_POST['kilometrage'] ?? '');

    $formData = [
        'marque' => $marque,
        'modele' => $modele,
        'annee' => $annee,
        'carburant' => $carburant,
        'couleur' => $couleur,
        'immatriculation' => $immatriculation,
        'prix_par_jour' => $prixjour,
        'kilometrage' => $kilometrage
    ];

    $prixjour = filter_input(
        INPUT_POST,
        'prixjour',
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 20000,
                'max_range' => 80000
            ]
        ]
    );

    $kilometrage = filter_input(
            INPUT_POST,
            'kilometrage',
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0
                ]
            ]
    );

    if (
        empty($marque) ||
        empty($modele) ||
        empty($annee) ||
        empty($carburant) ||
        empty($couleur) ||
        empty($immatriculation) ||
        empty($prixjour) ||
        $kilometrage === ''
    ) {
        $error = "Tous les champs sont obligatoires.";
    } elseif ($prixjour === false || $prixjour === null) {
        $error = "Le prix par jour doit être un entier entre 20 000 et 80 000.";
    } elseif ($kilometrage === false || $kilometrage === null) {
        $error = "Le kilométrage doit être un entier positif ou nul.";
    } else {
        $sql = "
            UPDATE vehicule
            SET marque = :marque,
                modele = :modele,
                immatriculation = :immatriculation,
                prix_par_jour = :prixjour,
                kilometrage = :kilometrage,
                annee = :annee,
                carburant = :carburant,
                couleur = :couleur
            WHERE vehicule_id = :id
        ";

        try {
            $stmt = db()->prepare($sql);

            $stmt->execute([
                ':marque' => $marque,
                ':modele' => $modele,
                ':immatriculation' => $immatriculation,
                ':prixjour' => $prixjour,
                ':kilometrage' => $kilometrage,
                ':annee' => $annee,
                ':carburant' => $carburant,
                ':couleur' => $couleur,
                ':id' => $id
            ]);

            redirect('/kari2/index.php#vehicles');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "Cette immatriculation existe déja";
            } else {
                error_log($e->getMessage());
                $error = "Une erreur est survenue pendant la modification.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kari | Modifier un véhicule</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="min-h-screen bg-[#f5f7f5] font-sans text-ink">

    <header class="h-20 bg-white border-b border-gray-100 px-5 md:px-8 flex items-center justify-between">
        <div>
            <p class="text-xs text-gray-400">Kari / Gestion / Véhicules</p>
            <h1 class="font-display font-bold text-lg">Espace de gestion</h1>
        </div>

        <div class="w-10 h-10 bg-forest rounded-xl flex items-center justify-center text-white font-bold text-xl">
            K
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-5 md:p-8">

        <div class="mb-8">
            <p class="text-sm text-forest font-semibold">Gestion des véhicules</p>

            <h2 class="font-display text-3xl font-extrabold mt-1">
                Modifier un véhicule
            </h2>

            <p class="text-gray-400 mt-2">
                Modifiez les informations du véhicule sélectionné.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8">

            <div class="mb-6">
                <h3 class="font-display font-bold text-lg">
                    Informations du véhicule
                </h3>

                <p class="text-sm text-gray-400 mt-1">
                    Modifiez les champs souhaités.
                </p>
            </div>

            <form method="POST" action="?edit=<?= (int) $id ?>">

                <?php if ($error !== ''): ?>
                    <p class="text-red-500 text-sm mb-4">
                        <?= e($error) ?>
                    </p>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">Marque</label>
                        <input type="text" name="marque"
                            value="<?= e($formData['marque']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Modèle</label>
                        <input type="text" name="modele"
                            value="<?= e($formData['modele']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Année</label>
                        <input type="number" name="annee"
                            min="1900"
                            max="<?= date('Y') ?>"
                            value="<?= e((string) $formData['annee']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Carburant</label>
                        <input type="text" name="carburant"
                            value="<?= e($formData['carburant']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Couleur</label>
                        <input type="text" name="couleur"
                            value="<?= e($formData['couleur']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Immatriculation</label>
                        <input type="text" name="immatriculation"
                            pattern="[0-9]{1,5}-[A-Z]-[0-9]"
                            value="<?= e($formData['immatriculation']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Prix par jour (centimes)</label>
                        <input type="number" name="prixjour"
                            min="20000" max="80000" step="1"
                            value="<?= e((string) $formData['prix_par_jour']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Kilométrage</label>
                        <input type="number" name="kilometrage"
                            min="0" step="1"
                            value="<?= e((string) $formData['kilometrage']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest">
                    </div>

                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-gray-100">

                    <a href="/kari2/index.php#vehicles"
                        class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold text-center hover:bg-gray-50 transition">
                        Annuler
                    </a>

                    <button type="submit" name="update_vehicule"
                        class="px-6 py-3 rounded-xl bg-forest text-white font-semibold hover:bg-[#164735] transition">
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
