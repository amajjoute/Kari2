<?php
    require_once __DIR__ . '/../config/db.php';

    function get_reservation_form(): void
    {   
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||!isset($_POST['add_reservation'])) {
            return;
        }

        $client_id = $_POST['client_id'];
        $vehicule_id = $_POST['vehicule_id'];
        $date_debut = $_POST['datedebut'];
        $date_fin = $_POST['datefin'];
        $pix_par_jour_applique = trim($_POST['prixtotal'] ?? '');
        $caution = trim($_POST['caution'] ?? '');
        $statut = $_POST['statut'] ?? 'en_attente';

        if (
            empty($client_id) ||
            empty($vehicule_id) ||
            empty($date_debut) ||
            empty($date_fin) ||
            empty($pix_par_jour_applique) ||
            empty($caution)
        ) {
            exit("Tous les champs sont obligatoires.");
        }

        if ($date_debut >= $date_fin) {
            exit("La date de fin doit être postérieure à la date de début.");
        }

        $sql = "
                INSERT INTO reservation (
                                        client_id,
                                        vehicule_id,
                                        date_debut,
                                        date_fin,
                                        prix_par_jour_applique,
                                        caution,
                                        statut
                ) VALUES (
                        :client_id,
                        :vehicule_id,
                        :date_debut,
                        :date_fin,
                        :prix_par_jour_applique,
                        :caution,
                        :statut
                )
        ";

        $stmt = db()->prepare($sql);
        $stmt->execute([
            ':client_id' => $client_id,
            ':vehicule_id' => $vehicule_id,
            ':date_debut' => $date_debut,
            ':date_fin' => $date_fin,
            ':prix_par_jour_applique' => $pix_par_jour_applique,
            ':caution' => $caution,
            ':statut' => $statut
        ]);

        redirect('/kari2/index.php#reservations');
    }
?>