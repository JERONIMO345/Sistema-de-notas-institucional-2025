<?php

$conexion = new Conexion();
if (isset($_POST["btnEnviar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $matricula = $_POST["matricula"];
    $numero_documento = $_POST["numero_ti"];
    $telefono = $_POST["telefono_celular"];
    $correo = $_POST["correo"];
    $direccion = $_POST["direccion"];
    $fecha_nacimiento = $_POST["fecha_nacimiento"];

    $consulta = "INSERT INTO estudiantes(nombre, apellido, matricula, numero_ti, telefono_celular, correo, direccion, fecha_nacimiento)
                VALUES('{$nombre}', '{$apellido}', '{$matricula}', '{$numero_documento}', '{$telefono}', '{$correo}', '{$direccion}', '{$fecha_nacimiento}');";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Estudiante creado exitosamente!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaEstudiantes'; </script>";
    }
    else{
        echo "<script> alert('¡Error al crear el estudiante!'); </script>";
        echo "<script> window.location.href='index.php?view=crearEstudiantes'; </script>";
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
    <h2>Nuevo Estudiante</h2>
    <form method="post">
        <label for="">Nombre</label><br>
        <input type="text" name="nombre" id="nombre" required><br>
        <label for="">Apellido</label><br>
        <input type="text" name="apellido" id="apellido" required><br>
        <label for="">Matricula</label><br>
        <input type="text" name="matricula" id="matricula" required><br>
        <label for="">Numero documento</label><br>
        <input type="text" name="numero_ti" id="numero_ti" required><br>
        <label for="">Telefono</label><br>
        <input type="text" name="telefono_celular" id="telefono_celular" required><br>
        <label for="">Correo</label><br>
        <input type="email" name="correo" id="correo" required><br>
        <label for="">Direccion</label><br>
        <input type="text" name="direccion" id="direccion" required><br>
        <label for="">Fecha nacimiento</label><br>
        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" required><br><br>

        <button type="submit" name="btnEnviar">Enviar</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>