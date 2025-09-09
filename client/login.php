<?php
require __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;

session_start();

if (isset($_SESSION['token'])) {
    echo "Ya hay un usuario autenticado.";
    echo '<p><a href="logout.php">Cerrar sesión</a></p>';
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['email']) || empty($_POST['password'])) {
        echo "Debes introducir el email y la contraseña.";
    } else {
        try {
            $client = new Client(['http_errors' => false]);
            $url = 'http://localhost:8080/api/login';

            $response = $client->post($url, [
                'form_params' => [
                    'email' => $_POST['email'],
                    'password' => $_POST['password']
                ]
            ]);

            $code = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($code === 200 && isset($body['token'])) {
                $_SESSION['token'] = $body['token'];
                echo "<h1>Login realizado con éxito<h1><br>";
                echo '<p><a href="mascotas.php">Ir al listado de mascotas</a></p>';
                exit;
            } else {
                echo "Error {$code}: " . htmlspecialchars($body['mensaje'] ?? 'Error en el servicio');
            }
        } catch (Exception $e) {
            echo "Error al conectar con el servicio: " . $e->getMessage();
        }
    }
}

if (!isset($_SESSION['token'])) {
    ?>
    <form method="post" action="">
        <label>Email: <input type="email" name="email" required></label><br><br>
        <label>Contraseña: <input type="password" name="password" required></label><br><br>
        <button type="submit">Iniciar sesión</button>
    </form>
    <?php
}