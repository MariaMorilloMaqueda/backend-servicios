<?php
require_once 'vendor/autoload.php';

use GuzzleHttp\Client;

session_start();
if (!isset($_SESSION['token'])) {
    echo '<p>No estás autenticado. <a href="login.php">Inicia sesión aquí</a>.<p>';
} else {
    $client = new Client(['http_errors' => false]);
    $url = 'http://localhost:8080/api/mascotasMMM';

    try {
        $response = $client->get($url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $_SESSION['token']
            ]
        ]);

        $code = $response->getStatusCode();
        $body = json_decode($response->getBody(), true);

        if ($code === 200) {
            $mascotas =  $body;

            echo '<p><a href="logout.php">Cerrar sesión</a><p>';

            echo "<h2>Listado de mascotas</h2>";

            if (empty($mascotas)) {
                echo "<h1>No hay mascotas para mostrar.</h1>";
                echo '<p><a href="nuevamascota.php">Formulario para crear nueva mascota</a></p>';
            } else {
                echo "<table border='1' cellpadding='8'>";
                echo "<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Tipo</th><th>Pública</th><th>Me gusta</th></tr>";
                foreach ($mascotas as $mascota) {
                    echo "<tr>
                        <td>{$mascota['id']}</td>
                        <td>{$mascota['nombre']}</td>
                        <td>{$mascota['descripcion']}</td>
                        <td>{$mascota['tipo']}</td>
                        <td>" . ($mascota['publica'] ? 'Sí' : 'No') . "</td>
                        <td>{$mascota['megusta']}</td>
                    </tr>";
                }
                echo "</table>";
                echo '<p><a href="cambiarmascota.php">Formulario para modificar una mascota</a></p>';
                echo '<p><a href="borrarmascota.php">Formulario para eliminar una mascota</a></p>';
                echo '<p><a href="nuevamascota.php">Formulario para crear nueva mascota</a></p>';
            }
        } else {
            echo "Error al obtener mascotas. Código: $code";
            echo "Mensaje: " . ($body['mensaje'] ?? 'Error en el servicio');
        }

    } catch (Exception $e) {
        echo "Error al conectar con el servicio: " . $e->getMessage();
    }
}