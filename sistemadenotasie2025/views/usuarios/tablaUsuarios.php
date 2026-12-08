<?php

$conexion = new Conexion();
$consulta = "SELECT * FROM usuarios ORDER BY id_usuario DESC;";
$tabla_usuarios = $conexion->traerDatos($consulta);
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

    /* Estilos del Modal */
    .modal {
        display: none;  /* Inicialmente el modal está oculto */
        position: fixed;
        z-index: 10;  /* Se asegura de que el modal esté por encima de otros elementos */
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;  /* Si el contenido del modal es muy largo, se puede desplazar */
        background-color: rgba(0, 0, 0, 0.4);  /* Fondo oscuro semi-transparente */
    }

    /* Contenido del modal */
    .modal-content {
        background-color: #fff;
        margin: 15% auto;  /* Centrado vertical y horizontal */
        padding: 20px;
        border: 1px solid #888;
        width: 80%;  /* Ancho del modal */
        max-width: 500px;  /* Tamaño máximo del modal */
        border-radius: 10px;
    }

    /* El botón para cerrar el modal */
    .close-btn {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    /* Cambio de color al pasar el ratón por encima del botón de cierre */
    .close-btn:hover,
    .close-btn:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<div>
    <h2>Tabla Usuarios</h2>
    <table>
        <thead>
            <th>ID</th>
            <th>Nombre</th>
            <th>Estado</th>
            <th>Correo</th>
            <th>Avatar</th>
            <th>Acciones</th>
        </thead>
        <tbody>
            <?php foreach ($tabla_usuarios as $data): ?>
                <tr>
                        <td><?= $data["id_usuario"];?></td>
                        <td><?= $data["nombre_usuario"];?></td>
                        <td><?= $data["estado"];?></td>
                        <td><?= $data["correo"];?></td>
                        <td><?= $data["avatar"];?></td>
                        <td> 
                            <a href="?view=editarUsuarios&id=<?= $data['id_usuario']; ?>">
                                <button class="cambiar" title="Editar"><i class="fa fa-edit"></i></button>
                            </a>
                            <button class="eliminar" id="openModalBtn"><i class="fa fa-trash"></i></button>
                            <a href="">
                            </a>
                            <a href="">
                                <button class="editar"><i class="fa fa-key"></i></button>
                            </a>
                        </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Este es un Modal</h2>
            <p>Este es el contenido del modal. Puedes agregar lo que des aquí.</p>
        </div>
    </div>
    <script>
        // Obtener el modal
        var modal = document.getElementById("myModal");

        // Obtener el botón que abre el modal
        var btn = document.getElementById("openModalBtn");

        // Obtener el <span> que cierra el modal
        var span = document.getElementsByClassName("close-btn")[0];

        // Cuando el usuario hace clic en el botón, se muestra el modal
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // Cuando el usuario hace clic en <span> (el botón de cierre), se cierra el modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // Cuando el usuario hace clic fuera del modal, también se cierra
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</div>