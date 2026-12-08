<?php
require "config/conexion.php";
require "config/sesion.php";

$conexion = new Conexion();
$sesion = new Sesion();

if (isset($_SESSION["inicio_sesion"]) && $_SESSION["inicio_sesion"] == true)
{
    include_once "views/dashboard.php";
}
else
{
    if (isset($_POST["ingresar"]))
    {
        $user = $_POST["nombre_usuario"];
        $pass = sha1(md5(md5($_POST["clave"])));
        $consulta = "SELECT * FROM usuarios WHERE nombre_usuario = '{$user}' AND clave = '{$pass}'";
        $respuesta = $conexion->traerDatos($consulta);
        $datosUser = mysqli_fetch_assoc($respuesta);
        $countUser = mysqli_num_rows($respuesta);
        if ($countUser > 0)
        {
            $_SESSION["inicio_sesion"] = true;
            $_SESSION["nombre_usuario"] = $datosUser["nombre_usuario"];
            include_once "views/dashboard.php";
        }
        else
        {
            include_once "views/login.php";
        }
    }
    else
    {
        require_once "views/login.php";
    }
}
//$tabla = $conexion->traerDatos('SELECT * FROM estudiantes;');

?>