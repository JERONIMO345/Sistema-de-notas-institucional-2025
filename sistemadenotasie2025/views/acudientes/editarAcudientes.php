<?php

$conexion = new Conexion();
$consulta_tabla = "SELECT * FROM acudientes ORDER BY id DESC;";
$tabla_usuarios = $conexion->traerDatos($consulta_tabla);

if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
    //echo "<script> alert('Haz dado click'); </script>";
    $id = $_REQUEST["id"];
    $consulta = "SELECT * FROM acudientes WHERE id = '{$id}' LIMIT 1;";
    $datos = $conexion->traerDatos($consulta);
    $dataUser = mysqli_fetch_array($datos);
}

if (isset($_POST["btnEditar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $direccion = $_POST["direccion"];
    $telefono = $_POST["telefono_celular"];
    $correo = $_POST["correo"];
    $numero_cedula = $_POST["numero_cedula"];
    $parentesco = $_POST["parentesco"];
    $fecha_nacimiento = $_POST["fecha_nacimiento"];

    $consulta = "UPDATE acudientes SET nombre = '{$nombre}', apellido = '{$apellido}', direccion = '{$direccion}', telefono_celular = '{$telefono}', correo = '{$correo}', numero_cedula = '{$numero_cedula}', parentesco = '{$parentesco}', fecha_nacimiento = '{$fecha_nacimiento}' WHERE id = '{$id}'; ";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Acudiente actualizado exitosamente!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaAcudientes'; </script>";
    }
    else{
        echo "<script> alert('¡Error al actualizar el acudiente!'); </script>";
        echo "<script> window.location.href='index.php?view=editarAcudientes'; </script>";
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

    table{
        border-collapse: collapse;
        width: 100%;
    }

    td, th{
        border: 1px solid #a3a0a0ff;
        padding: 8px;
    }

    th{
        padding-top: 12px;
        padding-bottom: 12px;
        text-align: left;
        background-color: #38c4f3ff;
        /*background: linear-gradient(90deg, var(#00BFFF) 0%, var(#B620E0) 100%);*/
        color: white;
    }

    tr:hover{
        background-color: #ddd;
        cursor: pointer;
    }

    tr:nth-child(even){
        background-color: #f2f2f2;
    }

    .button{
        border: none;
        padding: 15px 32px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        cursor: pointer;
    }

    td>a{
        text-decoration: none;
    }
</style>

<div>
    <h2>Editar Acudiente</h2>
    <form method="post">
        <label for="">ID Acudiente</label><br>
        <input type="number" value="<?= $dataUser['id']; ?>" name="id" id="id" readonly required><br>
        <label for="">Nombre Acudiente</label><br>
        <input type="text" value="<?= $dataUser['nombre']; ?>" name="nombre" id="nombre" required><br>
        <label for="">Apellido Acudiente</label><br>
        <input type="text" value="<?= $dataUser['apellido']; ?>" name="apellido" id="apellido" required><br>
        <label for="">Direccion Acudiente</label><br>
        <input type="text" value="<?= $dataUser['direccion']; ?>" name="direccion" id="direccion" required><br>
        <label for="">Telefono Acudiente</label><br>
        <input type="text" value="<?= $dataUser['telefono_celular']; ?>" name="telefono_celular" id="telefono_celular" required><br>
        <label for="">Correo Acudiente</label><br>
        <input type="text" value="<?= $dataUser['correo']; ?>" name="correo" id="correo" required><br>
        <label for="">Numero documento Acudiente</label><br>
        <input type="text" value="<?= $dataUser['numero_cedula']; ?>" name="numero_cedula" id="numero_cedula" required><br>
        <label for="">Parentesco Acudiente</label><br>
        <input type="text" value="<?= $dataUser['parentesco']; ?>" name="parentesco" id="parentesco" required><br>
        <label for="">Fecha Nacimiento Acudiente</label><br>
        <input type= "date" value="<?= $dataUser['fecha_nacimiento']; ?>" name="fecha_nacimiento" id="fecha_nacimiento" required><br><br>

        <button type="submit" name="btnEditar">Guardar cambios</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>