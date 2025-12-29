<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
<link rel="stylesheet" href="../css/style.css?v=registro">
</head>
<body class="pag-formulario">
<h2>Registro de cliente</h2>

<form method="post" action="../logica/usuario_logic.php"> <!-- Uso de post para enviar la información al PHP que guarda el usuario en la base de datos de forma segura-->
    <label>Nombre *</label>
    <input type="text" name="nombre" required>

    <label>Email *</label>
    <input type="email" name="email" required>

    <label>Contraseña *</label>
    <input type="password" name="password" required>

    <label>Teléfono</label>
    <input type="text" name="telefono">

    <button type="submit" name="registrar">Registrarse</button>
</form>

</body>
</html>
