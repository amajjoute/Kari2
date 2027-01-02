<?php
    require_once __DIR__ . '/client.php';

    $nomComplet1 = new Client('Sara Amrani');
    $nomComplet2 = new Client('Karim Bennani');
    
    echo $nomComplet1->nomComplet() . "<br>" . $nomComplet2->nomComplet();
    
?>