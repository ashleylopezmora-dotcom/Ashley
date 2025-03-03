<?php

// Mostrar los datos de un usuario consumiento la api http://localhost/backend-php/POO/api.php 

$endpoint = "http://localhost/backend-php/POO/API/api-user.php";        

try {
    $response = file_get_contents($endpoint);
    if ($response === false) {
        throw new Exception("Error al obtener los datos de la API");
    }
    $data = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Error al decodificar la respuesta JSON");
    }
    
    // Mostrar los datos en formato legible
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

?>