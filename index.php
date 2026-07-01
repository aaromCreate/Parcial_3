<?php

require_once "controllers/ColaboradorController.php";
require_once "controllers/ReporteController.php";
require_once "models/Colaborador.php";
require_once "models/PerfilLaboral.php";
require_once "utilities/Sanitizer.php";
require_once "utilities/Signature.php";

$page = $_GET['page'] ?? 'colaboradores';

switch ($page) {

    case 'colaboradores':
        require "views/colaboradores_form.php";
        break;

    case 'guardar_colaborador':
        ColaboradorController::store($_POST);
        break;

    case 'perfiles':
        require "views/perfiles_form.php";
        break;

    case 'guardar_perfil':

        $data = array_map([Sanitizer::class, "text"], $_POST);

        $data["ocupacion"] = $data["puesto"];
        $data["empleado_activo"] = $data["es_activo"] ?? 1;

        $data["firma"] = Signature::generate([
            $data["salario"],
            $data["colaborador_id"],
            $data["ocupacion"],
            $data["fecha_inicio"]
        ]);

        PerfilLaboral::insert($data);

        header("Location: index.php?page=reporte");
        break;

    case 'reporte':
        $data = ReporteController::index();
        require "views/reporte.php";
        break;

    default:
        require "views/colaboradores_form.php";
        break;
}