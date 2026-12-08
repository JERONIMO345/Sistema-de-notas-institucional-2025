<?php

$conexion = new Conexion();
if (isset($_POST["btnEnviar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $materia = $_POST["materia"];
    $consulta = "INSERT INTO materias (nombre_materia)
                VALUES('{$materia}');";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Materia creada exitosamente!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaMaterias'; </script>";
    }
    else{
        echo "<script> alert('¡Error al crear la materia!'); </script>";
        echo "<script> window.location.href='index.php?view=crearMaterias'; </script>";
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
    <h2>Nueva Materia</h2>
    <form method="post">
        <label for="">Nombre materia</label><br>
        <input type="text" name="materia" id="materia" required><br><br>

        <button type="submit" name="btnEnviar">Enviar</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>