<?php

require_once "models/Database.php";

class Colaborador
{
    public static function insert($data)
    {
        $db = Database::connect();

        $sql = "INSERT INTO colaboradores
    (identidad, nombre, apellido, edad, tipo_sangre, sexo, nacionalidad, ruta, correo, celular)
    VALUES (?,?,?,?,?,?,?,?,?,?)";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            $data['identidad'],
            $data['nombre'],
            $data['apellido'],
            $data['edad'],
            $data['tipo_sangre'],
            $data['sexo'],
            $data['nacionalidad'],
            $data['ruta'],
            $data['correo'],
            $data['celular']
        ]);
    }
    public static function exists($identidad)
    {
        $db = Database::connect();
        $sql = "SELECT COUNT(*) FROM colaboradores WHERE identidad = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$identidad]);
        return $stmt->fetchColumn() > 0;
    }

    public static function all()
    {
        $db = Database::connect();
        return $db->query("SELECT * FROM colaboradores")->fetchAll(PDO::FETCH_ASSOC);
    }
}