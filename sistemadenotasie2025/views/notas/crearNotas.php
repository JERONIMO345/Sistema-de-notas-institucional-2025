<?php

$conexion = new Conexion();
if (isset($_POST["btnEnviar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $nota = $_POST["nota"];
    $consulta = "INSERT INTO notas (nota)
                VALUES('{$nota}');";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Nota creada exitosamente!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaNotas'; </script>";
    }
    else{
        echo "<script> alert('¡Error al crear la nota!'); </script>";
        echo "<script> window.location.href='index.php?view=crearNotas'; </script>";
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
    <h2>Nueva Nota</h2>
    <form method="post">
        <label for="">Valor nota</label><br>
        <input type="number" name="nota" id="nota" required><br><br>

        <button type="submit" name="btnEnviar">Enviar</button>
        <button type="reset">Reiniciar</button>
    </form>
</div>