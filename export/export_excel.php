<?php
require_once "../models/Database.php";

$db = Database::connect();

$sql = "SELECT c.nombre, c.apellido, p.puesto, p.salario, p.fecha_inicio
        FROM perfiles_laborales p
        JOIN colaboradores c ON c.id = p.colaborador_id";

$data = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=reporte_rrhh.xls");

echo "Nombre\tApellido\tPuesto\tSalario\tFecha Inicio\n";

foreach ($data as $row) {
        echo $row["nombre"] . "\t" .
                $row["apellido"] . "\t" .
                $row["puesto"] . "\t" .
                $row["salario"] . "\t" .
                $row["fecha_inicio"] . "\n";
}