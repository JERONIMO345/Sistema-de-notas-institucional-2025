<?php

$conexion = new Conexion();
if (isset($_POST["btnEnviar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $jornada = $_POST["jornada"];

    $consulta = "INSERT INTO jornadas(jornada)
                VALUES('{$jornada}');";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Jornada creada exitosamente!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaJornadas'; </script>";
    }
    else{
        echo "<script> alert('¡Error al crear la jornada!'); </script>";
        echo "<script> window.location.href='index.php?view=crearJornadas'; </script>";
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
    <h2>Nueva Jornada</h2>
    <form method="post">
        <label for="">Nombre jornada</label><br>
        <input type="text" name="jornada" id="jornada" required><br><br>

        <button type="submit" name="btnEnviar">Enviar</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>