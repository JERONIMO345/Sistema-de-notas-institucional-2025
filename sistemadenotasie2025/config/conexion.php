<?php

class Conexion
{
    public $host;
    public $user;
    public $pass;
    public $database_name;

    public $conexion;

    //funcion (conectar)
    public function __construct()
    {
        $this->host = "localhost";
        $this->user = "root";
        $this->pass = "";
        $this->database_name = "sistema_notas_ie_db";

        $this->conexion = new mysqli($this->host, $this->user, $this->pass, $this->database_name);
        $this->conexion->set_charset("utf8");

        if($this->conexion->connect_error)
        {
            echo "Error al conectar :(";
        }
        else
        {
            //echo "Conexion exitosa :)";
        }
    }

    //Metodo para traer los datos

    public function traerDatos($consulta)
    {
        echo "Conectado";
        try
        {
            $datos = $this->conexion->query($consulta);
            return $datos;
        }
        catch (Exception $ex)
        {
            echo $ex->getMessage();
        }
    }

    //Metodo para transacciones de datos (insert into, update y delete)

    public function transaccionDatos($consulta)
    {
        //echo "Conectado";
        try
        {
            $sql = $this->conexion->query($consulta);
            if($sql){
                return true;
            }
            else
            {
                return false;
            }
        }
        catch (Exception $ex)
        {
            echo $ex->getMessage();
        }
    }

}

?>