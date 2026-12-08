<?php

$conexion = new Conexion();
$consulta = "SELECT * FROM notas ORDER BY id_nota DESC;";
$tabla_notas = $conexion->traerDatos($consulta);
//var_dump($tabla_usuarios);
//exit();

if (isset($_POST["btnEliminar"])){
    //echo "<script> alert('Haz dado click'); </script>";
    $id_nota = $_POST["id_nota"];

    $consulta = "DELETE FROM notas WHERE id_nota = '{$id_nota}'; ";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('Nota eliminada exitosamente! ✅'); </script>";
        echo "<script> window.location.href='index.php?view=tablaNotas'; </script>";
    }
    else{
        echo "<script> alert('¡Error al eliminar la nota! ❌'); </script>";
        echo "<script> window.location.href='index.php?view=tablaNotas'; </script>";
    }
}

?>


<style>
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

    .editar{
        background-color: #384bf3ff;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 15px;
    }

    .editar:hover{
        background-color: #5f6ef8ff;
        cursor: pointer;
    }
    .eliminar{
        background-color: #f33838ff;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 15px;
    }
    .eliminar:hover{
        background-color: #f85f5fff;
        cursor: pointer;
    }
    .cambiar{
        background-color: #5dc953ff;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 15px;
    }
    .cambiar:hover{
        background-color: #6b9461ff;
        cursor: pointer;
    }

    td>a{
        text-decoration: none;
    }
</style>

<div>
    <h2>Tabla Notas</h2>
    <table>
        <thead>
            <th>ID</th>
            <th>Nota</th>
            <th>Acciones</th>
        </thead>
        <tbody>
            <?php foreach ($tabla_notas as $data): ?>
                <tr>
                        <td><?= $data["id_nota"];?></td>
                        <td><?= $data["nota"];?></td>
                        <td> 
                            <a href="?view=editarNotas&id=<?= $data['id_nota']; ?>">
                                <button class="cambiar" title="Editar"><i class="fa fa-edit"></i></button>
                            </a>
                            <button type="button" class="eliminar" data-toggle="modal" data-target="#myModal" name="btnEliminar" ><i class="fa fa-trash"></i></button>
                            <a href="">
                                <button class="editar"><i class="fa fa-key"></i></button>
                            </a>
                        </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

  <!-- The Modal -->
  <div class="modal" id="myModal">
    <div class="modal-dialog">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Modal Heading</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
          Modal body..
        </div>
        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
        
      </div>
    </div>
  </div>


</div>


