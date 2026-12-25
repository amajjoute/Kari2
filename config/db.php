<?php
function db(): PDO
{
    $host = "localhost";
    $dbname = "kari";
    $username = "root";
    $password = "Salimos@1234";
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
        return $pdo;

    } catch (PDOException $e) {
        error_log($e -> getMessage());

        http_response_code(500);
        exit("Une erreur servenue. Veuillez reessayer plus tard.");
    }
}

function redirect(string $url): void
{
    header("Location: ".$url);
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>