<?php

$conexion = new Conexion();
if (isset($_POST["btnEnviar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $periodo = $_POST["periodo"];
    $consulta = "INSERT INTO periodos (periodo)
                VALUES('{$periodo}');";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Periodo creado exitosamente!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaPeriodos'; </script>";
    }
    else{
        echo "<script> alert('¡Error al crear el periodo!'); </script>";
        echo "<script> window.location.href='index.php?view=crearPeriodos'; </script>";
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
    <h2>Nuevo Periodo</h2>
    <form method="post">
        <label for="">Periodo</label><br>
        <input type="text" name="periodo" id="periodo" required><br><br>

        <button type="submit" name="btnEnviar">Enviar</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>