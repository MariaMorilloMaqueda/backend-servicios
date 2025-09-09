<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario para crear nueva mascota</title>
</head>
<body>
    <p><a href="logout.php">Cerrar sesión</a><p>
    <h1>Crea una nueva mascota</h1>
    <form class="formulario" action="crearmascota.php" method="post">
        <label>Nombre: <input type="text" name="nombre" id=""></label><br>
        <label>Descripción: <textarea name="descripcion" id=""></textarea></label><br>
        <label> Tipo:
            <select name="tipo" id="">
                <option>Perro</option>
                <option>Gato</option>
                <option>Pájaro</option>
                <option>Dragón</option>
                <option>Conejo</option>
                <option>Hamster</option>
                <option>Tortuga</option>
                <option>Pez</option>
                <option>Serpiente</option>
            </select>
        </label><br>
        <label> Pública:
            <select name="publica" id="">
                <option>Si</option>
                <option>No</option>
            </select>
        </label><br>
        <input type="submit" value="Crear">
    </form>
    <p><a href="mascotas.php">Volver al listado de mascotas.</a><p>
</body>
</html>