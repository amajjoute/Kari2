<?php
    require_once __DIR__ . '/../config/db.php';

    function get_vehicules_form(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['add_vehicule'])) {
            return;
        }

        $marque = trim($_POST['marque'] ?? '');
        $modele = trim($_POST['modele'] ?? '');
        $annee = trim($_POST['annee'] ?? '');
        $carburant = trim($_POST['carburant'] ?? '');
        $couleur = trim($_POST['couleur'] ?? '');
        $immatriculation = trim($_POST['immatriculation'] ?? '');
        $prixjour = trim($_POST['prixjour'] ?? '');
        $kilometrage = trim($_POST['kilometrage'] ?? '');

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
            exit("Tous les champs sont obligatoires.");
        }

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

        if ($prixjour === false || $prixjour === null) {
            exit("Le prix par jour doit être un entier entre 20 000 et 80 000.");
        }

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

        if ($kilometrage === false || $kilometrage === null) {
            exit("Le kilométrage doit être un entier positif ou nul.");
        }

        $sql = "
                INSERT INTO vehicule (marque, modele, immatriculation, prix_par_jour, kilometrage, annee, carburant, couleur)
                VALUES (:marque, :modele, :immatriculation, :prix_par_jour, :kilometrage, :annee, :carburant, :couleur)
        ";

        $stmt = db()->prepare($sql);

        $stmt->execute([
            ':marque' => $marque,
            ':modele' => $modele,
            ':immatriculation' => $immatriculation,
            ':prix_par_jour' => $prixjour,
            ':kilometrage' => $kilometrage,
            ':annee' => $annee,
            ':carburant' => $carburant,
            ':couleur' => $couleur
        ]);

        redirect('/kari2/index.php#vehicles');
    }

    function show_vehicules_table(): array
    {
        $stmt = db()->query("
                            SELECT * FROM vehicule
                            ORDER BY vehicule_id DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function get_vehicule_by_id(int $id): array|false
    {
        $sql = "
                SELECT * FROM vehicule
                WHERE vehicule_id = :id
        ";
        $stmt= db()->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function delete_vehicule(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['delete_vehicule'])) {
            return;
        }

        $id = filter_input(INPUT_POST, 'vehicule_id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            exit("Identifiant du vehicule invalide.");
        }

        $pdo = db();

        $stmt = $pdo->prepare("
                            SELECT COUNT(*)
                            FROM reservation
                            WHERE vehicule_id = :id
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        $reservationCount = (int) $stmt->fetchColumn();

        if ($reservationCount > 0) {
            redirect('/kari2/index.php?error=vehicule_has_reservations#vehicles');
        }

        $stmt = $pdo->prepare("
            DELETE FROM vehicule
            WHERE vehicule_id = :id
        ");

        $stmt->execute([':id' => $id]);

        redirect('/kari2/index.php#vehicles');
    }
?>