<?php
require_once 'vendor/autoload.php';

use GuzzleHttp\Client;

session_start();

$resultado = '';
$token = $_SESSION['token'];

if (!isset($_SESSION['token'])) {
    $resultado = 'No estás autenticado. <a href="login.php">Inicia sesión aquí</a>.';

} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id']??'';
    $descripcion = $_POST['descripcion']??'';
    $publica = $_POST['publica']??'';

    $client = new Client(['http_errors' => false]);
    $url = "http://localhost:8080/api/mascotaMMM/$id";

    try {

        $response = $client->put($url, [
            'json' => [
                'descripcion' => $descripcion,
                'publica' => $publica
            ],
            'headers' => [
                'Authorization' => 'Bearer ' . $token
            ]
        ]);

        $code = $response->getStatusCode();
        $body = json_decode($response->getBody(), true);

        $resultado = "<p>Código HTTP: $code</p>";

        if ($code === 200) {
            $resultado .= "<p>Mascota actualizada correctamente.</p><br>" . print_r($body, true);
        } elseif ($code === 400 || $code === 403 || $code === 404) {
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
    <title>Cambiar descripción y visibilidad</title>
</head>
<body>
    <p><a href="logout.php">Cerrar sesión</a><p>
    <h1>Cambiar la descipción y el estado de tu mascota</h1>

    <?php if (!empty($resultado)) echo $resultado; ?>
    <?php if ($token): ?>
        <form class="formulario" action="cambiarmascota.php" method="post">
            <label>ID de la mascota: <input name="id"></label><br><br>
            <label>Descripción: <textarea name="descripcion" id=""></textarea></label><br>
            <label> Pública:
                <select name="publica" id="">
                    <option>Si</option>
                    <option>No</option>
                </select>
            </label><br>
            <input type="submit" value="Actualizar">
        </form>
    <?php endif; ?>
    <p><a href="mascotas.php">Volver al listado de mascotas</a><p>
</body>
</html>