<?php

$conexion = new Conexion();
$consulta_tabla = "SELECT * FROM usuarios ORDER BY id_usuario DESC;";
$tabla_usuarios = $conexion->traerDatos($consulta_tabla);

if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
    //echo "<script> alert('Haz dado click'); </script>";
    $id = $_REQUEST["id"];
    $consulta = "SELECT * FROM usuarios WHERE id_usuario = '{$id}' LIMIT 1;";
    $datos = $conexion->traerDatos($consulta);
    $dataUser = mysqli_fetch_array($datos);
}

if (isset($_POST["btnEditar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $id_usuario = $_POST["id_usuario"];
    $nombre_usuario = $_POST["nombre_usuario"];
    $correo = $_POST["correo"];

    $consulta = "UPDATE usuarios SET nombre_usuario = '{$nombre_usuario}', correo = '{$correo}' WHERE id_usuario = '{$id_usuario}'; ";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('Usuario actualizado exitosamente! ✅'); </script>";
        echo "<script> window.location.href='index.php?view=tablaUsuarios'; </script>";
    }
    else{
        echo "<script> alert('¡Error al actualizar el usuario! ❌'); </script>";
        echo "<script> window.location.href='index.php?view=editarUsuarios'; </script>";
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
    <h2>Editar Usuario</h2>
    <form method="post">
        <label for="">ID Usuario</label><br>
        <input type="number" value="<?= $dataUser['id_usuario']; ?>" name="id_usuario" id="id_usuario" readonly required><br>
        <label for="">Nombre Usuario</label><br>
        <input type="text" value="<?= $dataUser['nombre_usuario']; ?>" name="nombre_usuario" id="nombre_usuario" required><br>
        <label for="">Correo Electronico</label><br>
        <input type="email" value="<?= $dataUser['correo']; ?>" name="correo" id="correo" required><br>
        <label for="">Avatar</label><br>
        <input type="file" value="<?= $dataUser['avatar']; ?>" name="avatar" id="avatar"><br><br>

        <button type="submit" name="btnEditar">Guardar cambios</button>
        <button type="reset">Reiniciar</button>
        
    </form>
    
    <button id="openModalBtn">Abrir Modal</button>
</div>
