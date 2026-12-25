
<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../pages/clients.php';

$id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit("Identifiant du client invalide.");
}

$client = get_client_by_id($id);

if (!$client) {
    http_response_code(404);
    exit("Client introuvable.");
}

$error = '';

$formData = $client;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_client'])) {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $tel = trim($_POST['tel'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $date_permis = trim($_POST['date_permis'] ?? '');

    $formData = [
        'nom' => $nom,
        'prenom' => $prenom,
        'tel' => $tel,
        'email' => $email,
        'ville' => $ville,
        'date_permis' => $date_permis
    ];

    if (
        empty($nom) ||
        empty($prenom) ||
        empty($tel) ||
        empty($email) ||
        empty($ville) ||
        empty($date_permis)
    ) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse e-mail invalide.";
    } else {
        $sql = "
            UPDATE client
            SET nom = :nom,
                prenom = :prenom,
                tel = :tel,
                email = :email,
                ville = :ville,
                date_permis = :date_permis
            WHERE client_id = :id
        ";

        try {
            $stmt = db()->prepare($sql);

            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':tel' => $tel,
                ':email' => $email,
                ':ville' => $ville,
                ':date_permis' => $date_permis,
                ':id' => $id
            ]);

            redirect('/kari2/index.php#clients');
            
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "Ce numéro de téléphone ou cette adresse e-mail existe déjà.";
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

    <title>Kari | Modifier un client</title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="min-h-screen bg-[#f5f7f5] font-sans text-ink">


    <header class="h-20 bg-white border-b border-gray-100 px-5 md:px-8 flex items-center justify-between">
        <div>
            <p class="text-xs text-gray-400">Kari / Gestion / Clients</p>
            <h1 class="font-display font-bold text-lg">Espace de gestion</h1>
        </div>

        <div class="w-10 h-10 bg-forest rounded-xl flex items-center justify-center text-white font-bold text-xl">
            K
        </div>
    </header>


    <main class="max-w-4xl mx-auto p-5 md:p-8">


        <div class="mb-8">
            <p class="text-sm text-forest font-semibold">Gestion des clients</p>

            <h2 class="font-display text-3xl font-extrabold mt-1">
                Modifier un client
            </h2>

            <p class="text-gray-400 mt-2">
                Modifiez les informations du client sélectionné.
            </p>
        </div>


        <div class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8">

            <div class="mb-6">
                <h3 class="font-display font-bold text-lg">
                    Informations du client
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
                        <label class="block text-sm font-semibold mb-2">
                            Nom
                        </label>

                        <input
                            type="text"
                            name="nom"
                            value="<?= e($formData['nom']) ?>"
                            minlength="2"
                            maxlength="40"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                        >
                    </div>


                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Prénom
                        </label>

                        <input
                            type="text"
                            name="prenom"
                            value="<?= e($formData['prenom']) ?>"
                            minlength="2"
                            maxlength="40"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                        >
                    </div>


                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Téléphone
                        </label>

                        <input
                            type="tel"
                            name="tel"
                            value="<?= e($formData['tel']) ?>"
                            pattern="06[0-9]{8}"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                        >
                    </div>


                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Adresse e-mail
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="<?= e($formData['email']) ?>"
                            maxlength="100"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                        >
                    </div>


                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Ville
                        </label>

                        <input
                            type="text"
                            name="ville"
                            value="<?= e($formData['ville']) ?>"
                            minlength="2"
                            maxlength="50"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                        >
                    </div>


                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Date d'obtention du permis
                        </label>

                        <input
                            type="date"
                            name="date_permis"
                            value="<?= e($formData['date_permis']) ?>"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-forest"
                        >
                    </div>

                </div>


                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-gray-100">

                    <a
                        href="/kari2/index.php#clients"
                        class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold text-center hover:bg-gray-50 transition"
                    >
                        Annuler
                    </a>

                    <button
                        type="submit"
                        name="update_client"
                        class="px-6 py-3 rounded-xl bg-forest text-white font-semibold hover:bg-[#164735] transition"
                    >
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>