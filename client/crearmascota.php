<?php
require_once 'vendor/autoload.php';

use GuzzleHttp\Client;

session_start();

if (!isset($_SESSION['token'])) {
    echo '<p>No estás autenticado. <a href="login.php">Inicia sesión aquí</a>.<p>';
} else {
    $datos = [
        'nombre' => $_POST['nombre'] ?? '',
        'descripcion' => $_POST['descripcion'] ?? '',
        'tipo' => $_POST['tipo'] ?? '',
        'publica' => $_POST['publica'] ?? ''
    ];
    
    $client = new Client(['http_errors' => false]);
    $url = 'http://localhost:8080/api/crearmascotaMMM';
    
    try {
        $response = $client->request('POST', $url, [
            'form_params' => $datos,
            'headers' => [
                'Authorization' => 'Bearer ' . $_SESSION['token']
            ]
        ]);
    
        $code = $response->getStatusCode();
        $body = json_decode($response->getBody(), true);
    
        echo "Código HTTP:</strong> $code<br>";
    
        if ($code === 200) {
            echo "ID de la mascota creada: {$body['id_mascota']}<br>";
            echo "Creado por:</strong> {$body['autor']}<br>";
            echo '<p><a href="mascotas.php">Volver al listado de mascotas.</a><p>';
        } elseif ($code === 400) {
            echo "Errores encontrados:";
            foreach ($body['errores'] as $campo => $mensajes) {
                foreach ($mensajes as $mensaje) {
                    echo "<li>$campo: $mensaje</li>";
                }
            }
            echo '<p><a href="mascotas.php">Volver al listado de mascotas</a><p>';
        } else {
            echo "Ha ocurrido un un error inesperado.";
        }
    } catch (Exception $e) {
        echo "Error al conectar con el servicio: " . $e->getMessage();
    }
}