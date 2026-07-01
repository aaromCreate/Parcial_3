<?php
require_once "models/Colaborador.php";
require_once "utilities/Sanitizer.php";
require_once "utilities/Validator.php";
require_once "utilities/Signature.php";

class ColaboradorController
{
    public static function store($data)
    {
        $data = array_map([Sanitizer::class, "text"], $data);

        if (
            !Validator::required($data["nombre"]) ||
            !Validator::required($data["apellido"]) ||
            !Validator::email($data["correo"])
        ) {
            die("❌ Datos inválidos");
        }
        if (Colaborador::exists($data['identidad'])) {
            die("❌ Esta identidad ya existe");
        }

        $data["firma"] = Signature::generate([
            $data["nombre"],
            $data["apellido"],
            $data["correo"],
            $data["identidad"]
        ]);

        Colaborador::insert($data);

        header("Location: index.php?action=formColaborador");
    }
}