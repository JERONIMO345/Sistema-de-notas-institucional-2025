<?php

$conexion = new Conexion();
$consulta_tabla = "SELECT * FROM usuarios ORDER BY id_usuario DESC;";
$tabla_usuarios = $conexion->traerDatos($consulta_tabla);

if (isset($_POST["btnEnviar"])){
    //echo "<script> alert('Haz dado click'); </script>";


    $nombre_usuario = $_POST["nombre_usuario"];
    $correo = $_POST["correo"];
    $password = sha1(md5(md5($_POST["clave"])));
    $estado = 1;
    $avatar = null;
    $consulta = "INSERT INTO usuarios (nombre_usuario, clave, estado, correo, avatar)
                VALUES('{$nombre_usuario}', '{$password}', '{$estado}', '{$correo}', '{$avatar}');";
    
    $response = $conexion->transaccionDatos($consulta);
    if ($response){
        echo "<script> alert('¡Registro exitoso!'); </script>";
        echo "<script> window.location.href='index.php?view=tablaUsuarios'; </script>";
    }
    else{
        echo "<script> alert('¡Error al registrar!'); </script>";
        echo "<script> window.location.href='index.php?view=crearUsuarios'; </script>";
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
    <h2>Nuevo Usuario</h2>
    <form method="post">
        <label for="">Nombre Usuario</label><br>
        <input type="text" name="nombre_usuario" id="nombre_usuario" required><br>
        <label for="">Clave</label><br>
        <input type="password" name="clave" id="clave1" required><br>
        <label for="">Confirmar clave</label><br>
        <input type="password" name="clave" id="clave2" required><br>
        <label for="">Correo Electronico</label><br>
        <input type="email" name="correo" id="correo" required><br>
        <label for="">Avatar</label><br>
        <input type="file" name="avatar" id="avatar"><br><br>
        <button type="submit" name="btnEnviar">Enviar</button>
        <button type="reset">Reiniciar</button>
    </form><br><br>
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
                                <a href="">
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
    <script>
        let password1 = document.getElementById("clave1");
        let password2 = document.getElementById("clave2");
        password1.onchange = password2.onkeyup = passwordMatch;
        function passwordMatch(){
            if(password1.value != password2.value){
                password2.setCustomValidity("Las contraseñas no son correctas");
            }
            else{
                password2.setCustomValidity("");
            }
        }
    </script>
</div>