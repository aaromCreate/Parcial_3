<?php

require_once "models/PerfilLaboral.php";
require_once "utilities/Signature.php";

class ReporteController
{
    public static function index()
    {
        return PerfilLaboral::report();
    }

    public static function check($row)
    {
        $data = [
            $row["nombre"] ?? "",
            $row["apellido"] ?? "",
            $row["puesto"] ?? "",
            $row["salario"] ?? "",
            $row["fecha_inicio"] ?? ""
        ];

        $firmaValida = Signature::verify($data, $row["firma"] ?? "");

        return [
            "nombre" => $row["nombre"] ?? "",
            "apellido" => $row["apellido"] ?? "",
            "puesto" => $row["puesto"] ?? "Sin asignar",
            "salario" => $row["salario"] ?? 0,
            "fecha_inicio" => $row["fecha_inicio"] ?? "",
            "es_activo" => $row["es_activo"] ?? 0,
            "firma_valida" => $firmaValida
        ];
    }
}