<?php

$conexion = new Conexion();
$consulta_tabla = "SELECT * FROM notas ORDER BY id_nota DESC;";
$tabla_usuarios = $conexion->traerDatos($consulta_tabla);

if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
    //echo "<script> alert('Haz dado click'); </script>";
    $id = $_REQUEST["id"];
    $consulta = "SELECT * FROM notas WHERE id_nota = '{$id}' LIMIT 1;";
    $datos = $conexion->traerDatos($consulta);
    $dataUser = mysqli_fetch_array($datos);
}

if (isset($_POST["btnEditar"])){
    echo "<script> alert('Haz dado click'); </script>";
    $id_nota = $_POST["id_nota"];
    $nota = $_POST["nota"];

    $consulta = "UPDATE notas SET nota = '{$nota}' WHERE id_nota = '{$id_nota}'; ";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('Nota actualizada exitosamente! ✅'); </script>";
        echo "<script> window.location.href='index.php?view=tablaNotas'; </script>";
    }
    else{
        echo "<script> alert('¡Error al actualizar la nota! ❌'); </script>";
        echo "<script> window.location.href='index.php?view=editarNotas'; </script>";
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
    <h2>Editar Nota</h2>
    <form method="post">
        <label for="">ID Nota</label><br>
        <input type="number" value="<?= $dataUser['id_nota']; ?>" name="id_nota" id="id_nota" readonly required><br>
        <label for="">Valor nota</label><br>
        <input type="number" value="<?= $dataUser['nota']; ?>" name="nota" id="nota" required><br><br>

        <button type="submit" name="btnEditar">Guardar cambios</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>