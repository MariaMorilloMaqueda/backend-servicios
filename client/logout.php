<?php
require __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;

session_start();

if (isset($_SESSION['token'])) {

    $client = new Client(['http_errors' => false]);

    $url = 'http://127.0.0.1:8080/api/logout';

    $token = $_SESSION['token'];

    try {
        $response = $client->post($url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $token
            ]
        ]);

        $code = $response->getStatusCode();
        $body = $response->getBody();
        $bodyJson = json_decode($body, true); 

        if ($code == 200) {
            unset($_SESSION['token']);
            echo "Has cerrado sesión exitosamente.";
        } else {
            echo "Error al cerrar sesión: " . $bodyJson['mensaje'];
        }
    } catch (Exception $e) {
        echo "Error al realizar la petición: " . $e->getMessage();
    }
} else {
    echo "No hay usuario autenticado. No se puede cerrar sesión.";
}