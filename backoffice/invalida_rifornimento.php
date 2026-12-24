<?php

#require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../carica_env.php';
require_once __DIR__ . '/../conn_ok.php';



// =====================================================
// RISPOSTA JSON
// =====================================================

header('Content-Type: application/json; charset=utf-8');


// =====================================================
// RECUPERO DATI POST
// =====================================================
 

$id = intval($_POST['id']) ?? '';



if (!$id || $id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID non valido'
    ]);
    exit;
}


$query = "
    UPDATE servizi.carburante_rifornimenti
    SET invalidato = true
    WHERE id = $1
    RETURNING id
";

$result = pg_prepare($conn_hub, "query", $query);
//echo  pg_last_error($conn_hub);
if (pg_last_error($conn_hub)){
    throw new Exception(pg_last_error($conn_hub));
}

$result = pg_execute($conn_hub, "query", array(
    $id
    ));

if ($result && pg_num_rows($result) === 1) {
    echo json_encode([
        'success' => true
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Rifornimento non trovato o aggiornamento non riuscito. Result '.$result
    ]);
}