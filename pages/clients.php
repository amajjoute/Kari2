<?php
    require_once __DIR__ . '/../config/db.php';

    function get_clients_form(): void
    {
        if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['add_client'])) {
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $tel = trim($_POST['tel'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $ville = trim($_POST['ville'] ?? '');
        $date_permis = trim($_POST['date_permis'] ?? '');

        if (
            empty($nom) ||
            empty($prenom) ||
            empty($tel) ||
            empty($email) ||
            empty($ville) ||
            empty($date_permis)
        ) {
            exit("Tous les champs sont obligatoires.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            exit("Adresse email invalide.");
        }

        $sql = "
            INSERT INTO client (nom, prenom, tel, email, ville, date_permis)
            VALUES (:nom, :prenom, :tel, :email, :ville, :date_permis);
        ";

        $stmt = db()->prepare($sql);

        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            'tel' => $tel,
            'email' => $email,
            'ville' => $ville,
            'date_permis' => $date_permis
        ]);

        redirect("/kari2/index.php#clients");
    }

    function show_clients_table(): array
    {
        $stmt = db()->query("
                            SELECT * FROM client
                            ORDER BY client_id DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function get_client_by_id(int $id): array|false
    {
        $stmt = db()->prepare("
                            SELECT * FROM client
                            WHERE client_id = :id
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function delete_client(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST' ||
            !isset($_POST['delete_client'])
        ) {
            return;
        }

        $id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            exit("Identifiant du client invalide.");
        }

        $pdo = db();

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM reservation
            WHERE client_id = :id
        ");

        $stmt->execute([':id' => $id]);

        $reservationsCount = (int) $stmt->fetchColumn();

        if ($reservationsCount > 0) {
            redirect('/kari2/index.php?error=client_has_reservations#clients');
        }

        $stmt = $pdo->prepare("
            DELETE FROM client
            WHERE client_id = :id
        ");

        $stmt->execute([':id' => $id]);

        redirect('/kari2/index.php#clients');
    }
?>