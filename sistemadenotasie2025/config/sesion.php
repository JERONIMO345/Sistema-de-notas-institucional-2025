<?php

class Sesion
{
    public function __construct()
    {
        session_start(); //Iniciar sesion de usuario
    }
    public function _cerrarSesion()
    {
        session_destroy(); //Destruye la sesion del usuario
    }
}

?>