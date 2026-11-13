
<?php

define("LONGITUD_MINIMA", 4);

$usuario = "";
$grupo = "";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = strtolower(trim($_POST["usuario"]));
    $grupo = $_POST["grupo"];

    if ($usuario == "") {
        $mensaje = "Error: escribe un nombre de usuario";
    }
    else if (strlen($usuario) < LONGITUD_MINIMA) {
        $mensaje = "Error: el usuario debe tener al menos 4 caracteres";
    }
    else if ($grupo != "asir1" && $grupo != "asir2" && $grupo != "smr1") {
        $mensaje = "Error: elige un grupo";
    }
    else {
        $mensaje = "Solicitud registrada. Tu cuenta será: "
        . htmlentities($grupo) . "_" . htmlentities($usuario);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Solicitud de cuenta</title>
</head>
<body>

<h2>Solicitar cuenta en el servidor</h2>

<form method="post">

    Usuario:
    <input type="text" name="usuario">

    <br><br>

    Grupo:
    <select name="grupo">
        <option value="">Elige tu grupo</option>
        <option value="asir1">ASIR 1</option>
        <option value="asir2">ASIR 2</option>
        <option value="smr1">SMR 1</option>
    </select>

    <br><br>

    <input type="submit" value="Solicitar">

</form>

<p><?php echo $mensaje; ?></p>

</body>
</html>
