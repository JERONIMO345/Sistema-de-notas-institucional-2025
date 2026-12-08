<?php

$conexion = new Conexion();
$consulta = "SELECT * FROM acudientes ORDER BY id DESC;";
$tabla_estudiantes = $conexion->traerDatos($consulta);
//var_dump($tabla_usuarios);
//exit();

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
    <h2>Tabla Acudientes</h2>
    <table>
        <thead>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Direccion</th>
            <th>Telefono</th>
            <th>Correo</th>
            <th>Numero documento</th>
            <th>Parentesco</th>
            <th>Fecha nacimiento</th>
            <th>Acciones</th>
        </thead>
        <tbody>
            <?php foreach ($tabla_estudiantes as $data): ?>
                <tr>
                        <td><?= $data["id"];?></td>
                        <td><?= $data["nombre"];?></td>
                        <td><?= $data["apellido"];?></td>
                        <td><?= $data["direccion"];?></td>
                        <td><?= $data["telefono_celular"];?></td>
                        <td><?= $data["correo"];?></td>
                        <td><?= $data["numero_cedula"];?></td>
                        <td><?= $data["parentesco"];?></td>
                        <td><?= $data["fecha_nacimiento"];?></td>
                        <td> 
                            <a href="?view=editarAcudientes&id=<?= $data['id']; ?>">
                                <button class="cambiar" title="Editar"><i class="fa fa-edit"></i></button>
                            </a>
                            <a href="">
                                <button class="eliminar"><i class="fa fa-trash"></i></button>
                            </a>
                            <a href="">
                                <button class="editar"><i class="fa fa-key"></i></button>
                            </a>
                        </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>