<?php

class Enrutador
{
    public function cargarVista($view)
    {
        switch ($view) {
            case 'dashboard':
                require_once "views/$view.php";
                break;
            case 'dataDashboard':
                require_once "views/$view.php";
                break;
            case 'crearUsuarios':
                require_once "views/usuarios/$view.php";
                break;
            case 'tablaUsuarios':
                require_once "views/usuarios/$view.php";
                break;
            case 'editarUsuarios':
                require_once "views/usuarios/$view.php";
                break;
            case 'crearEstudiantes':
                require_once "views/estudiantes/$view.php";
                break;
            case 'tablaEstudiantes':
                require_once "views/estudiantes/$view.php";
                break;
            case 'editarEstudiantes':
                require_once "views/estudiantes/$view.php";
                break;
            case 'crearAcudientes':
                require_once "views/acudientes/$view.php";
                break;
            case 'tablaAcudientes':
                require_once "views/acudientes/$view.php";
                break;
            case 'editarAcudientes':
                require_once "views/acudientes/$view.php";
                break;
            case 'crearGrupos':
                require_once "views/grupos/$view.php";
                break;
            case 'tablaGrupos':
                require_once "views/grupos/$view.php";
                break;
            case 'editarGrupos':
                require_once "views/grupos/$view.php";
                break;
            case 'crearJornadas':
                require_once "views/jornadas/$view.php";
                break;
            case 'tablaJornadas':
                require_once "views/jornadas/$view.php";
                break;
            case 'editarJornadas':
                require_once "views/jornadas/$view.php";
                break;
            case 'crearMaterias':
                require_once "views/materias/$view.php";
                break;
            case 'tablaMaterias':
                require_once "views/materias/$view.php";
                break;
            case 'editarMaterias':
                require_once "views/materias/$view.php";
                break;
            case 'crearNotas':
                require_once "views/notas/$view.php";
                break;
            case 'tablaNotas':
                require_once "views/notas/$view.php";
                break;
            case 'editarNotas':
                require_once "views/notas/$view.php";
                break;
            case 'crearPeriodos':
                require_once "views/periodos/$view.php";
                break;
            case 'tablaPeriodos':
                require_once "views/periodos/$view.php";
                break;
            case 'editarPeriodos':
                require_once "views/periodos/$view.php";
                break;
            case 'crearPeriodosAnuales':
                require_once "views/periodos_anuales/$view.php";
                break;
            case 'tablaPeriodosAnuales':
                require_once "views/periodos_anuales/$view.php";
                break;
            case 'editarPeriodosAnuales':
                require_once "views/periodos_anuales/$view.php";
                break;
            case 'crearProfesoresMaterias':
                require_once "views/profesores_materias/$view.php";
                break;
            case 'tablaProfesoresMaterias':
                require_once "views/profesores_materias/$view.php";
                break;
            case 'editarProfesoresMaterias':
                require_once "views/profesores_materias/$view.php";
                break;
            default:
                require_once "views/error/error.php";
                break;
        }
    }
}

?>