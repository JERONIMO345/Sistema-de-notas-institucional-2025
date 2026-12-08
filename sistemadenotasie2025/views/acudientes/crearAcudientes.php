<?php

$conexion = new Conexion();
if (isset($_POST["btnEnviar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $direccion = $_POST["direccion"];
    $telefono = $_POST["telefono_celular"];
    $correo = $_POST["correo"];
    $numero_cedula = $_POST["numero_cedula"];
    $parentesco = $_POST["parentesco"];
    $fecha_nacimiento = $_POST["fecha_nacimiento"];

    $consulta = "INSERT INTO acudientes(nombre, apellido, direccion, telefono_celular, correo, numero_cedula, parentesco, fecha_nacimiento)
                VALUES('{$nombre}', '{$apellido}', '{$direccion}', '{$telefono}', '{$correo}', '{$numero_cedula}', '{$parentesco}', '{$fecha_nacimiento}');";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Acudiente creado exitosamente!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaAcudientes'; </script>";
    }
    else{
        echo "<script> alert('¡Error al crear el acudiente!'); </script>";
        echo "<script> window.location.href='index.php?view=crearAcudientes'; </script>";
    }
}

?>

<style>
    input{
        border: none;
        padding: 10px;
        border-radius: 15px;
    }
    button{
        border: none;
        padding: 10px;
        border-radius: 15px;
        background-color: cyan;
    }
    button:hover{
        cursor: pointer;
    }
</style>

<div>
    <h2>Nuevo Acudiente</h2>
    <form method="post">
        <label for="">Nombre</label><br>
        <input type="text" name="nombre" id="nombre" required><br>
        <label for="">Apellido</label><br>
        <input type="text" name="apellido" id="apellido" required><br>
        <label for="">Direccion</label><br>
        <input type="text" name="direccion" id="direccion" required><br>
        <label for="">Telefono</label><br>
        <input type="text" name="telefono_celular" id="telefono_celular" required><br>
        <label for="">Correo Electronico</label><br>
        <input type="email" name="correo" id="correo" required><br>
        <label for="">Numero cedula</label><br>
        <input type="text" name="numero_cedula" id="numero_cedula" required><br>
        <label for="">Parentesco</label><br>
        <input type="text" name="parentesco" id="parentesco" required><br>
        <label for="">Fecha nacimiento</label><br>
        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" required><br><br>

        <button type="submit" name="btnEnviar">Enviar</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>