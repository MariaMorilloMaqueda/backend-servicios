<?php
require __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;

session_start();

$resultado = '';
$token = $_SESSION['token'];

if (!isset($_SESSION['token'])) {
    echo 'No estás autenticado. <a href="login.php">Inicia sesión aquí</a>.';
    exit;
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];

    $client = new Client(['http_errors' => false]);
    $url = "http://localhost:8080/api/mascotaMMM/$id";

    try {
        $response = $client->delete($url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $token
            ]
        ]);

        $code = $response->getStatusCode();
        $body = json_decode($response->getBody(), true);

        $resultado = "<p>Código HTTP: $code</p>";

        if (!empty($body)) {
            $resultado .= print_r($body, true);
        } else {
            $resultado .= "<p>Respuesta inesperada.</p>";
        }
    } catch (Exception $e) {
        $resultado = '<p>Error al conectar con el servicio: ' . $e->getMessage() . '</p>';
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar mascota</title>
</head>
<body>
    <p><a href="logout.php">Cerrar sesión</a></p>
    <h1>Eliminar una mascota</h1>

    <?php if (!empty($resultado)) echo $resultado; ?>

    <?php if ($token): ?>
        <form class="formulario" action="borrarmascota.php" method="post">
            <label>ID de la mascota: <input name="id" required></label><br><br>
            <input type="submit" value="Eliminar">
        </form>
    <?php endif; ?>

    <p><a href="mascotas.php">Volver al listado de mascotas</a></p>
</body>
</html>