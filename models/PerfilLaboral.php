<?php

require_once "models/Database.php";

class PerfilLaboral
{
    public static function insert($data)
    {
        $db = Database::connect();

        $sql = "INSERT INTO perfiles_laborales
        (colaborador_id, ocupacion, salario, fecha_inicio, fecha_fin, es_activo, empleado_activo, motivo, firma)
        VALUES (?,?,?,?,?,?,?,?,?)";

        $stmt = $db->prepare($sql);

        return $stmt->execute([
            $data["colaborador_id"],
            $data["ocupacion"],
            $data["salario"],
            $data["fecha_inicio"],
            $data["fecha_fin"],
            $data["es_activo"],
            $data["empleado_activo"],
            $data["motivo"],
            $data["firma"]
        ]);
    }

    public static function report()
    {
        $db = Database::connect();

        $sql = "SELECT 
                    c.nombre,
                    c.apellido,
                    p.*
                FROM perfiles_laborales p
                INNER JOIN colaboradores c 
                    ON c.id = p.colaborador_id";

        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}