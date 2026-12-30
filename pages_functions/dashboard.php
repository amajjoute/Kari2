
<?php

require_once __DIR__ . '/../config/db.php';

function total_clients(): int
{
    $stmt = db()->query("SELECT COUNT(*) FROM client");

    return (int) $stmt->fetchColumn();
}

function vehicules(): int
{
    $stmt = db()->query("SELECT COUNT(*) FROM vehicule");

    return (int) $stmt->fetchColumn();
}

function vehicules_disponibles(): int
{
    $stmt = db()->query("
        SELECT COUNT(*)
        FROM vehicule v
        WHERE NOT EXISTS (
            SELECT 1
            FROM reservation r
            WHERE r.vehicule_id = v.vehicule_id
              AND r.statut IN ('confirmee', 'en_attente', 'en_cours')
              AND r.date_debut <= CURDATE()
              AND r.date_fin >= CURDATE()
        )
    ");

    return (int) $stmt->fetchColumn();
}

function reservations_actives(): int
{
    $stmt = db()->query("
        SELECT COUNT(*)
        FROM reservation
        WHERE statut IN ('confirmee', 'en_cours')
          AND date_debut <= CURDATE()
          AND date_fin >= CURDATE()
    ");

    return (int) $stmt->fetchColumn();
}

function en_attente(): int
{
    $stmt = db()->query("
        SELECT COUNT(*)
        FROM reservation
        WHERE statut = 'en_attente'
    ");

    return (int) $stmt->fetchColumn();
}

function total_payment(): float
{
    $stmt = db()->query("
        SELECT COALESCE(SUM(montant), 0)
        FROM paiement
    ");

    return (float) $stmt->fetchColumn() / 100;
}

?>