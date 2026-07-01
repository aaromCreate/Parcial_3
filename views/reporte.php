<?php ob_start(); ?>

<div class="card">
    <h3>📊 Reporte de Perfiles Laborales</h3>

    <a href="export/export_excel.php" class="btn export">📤 Exportar Excel</a>

    <table>
        <thead>
            <tr>
                <th>Colaborador</th>
                <th>Puesto</th>
                <th>Salario</th>
                <th>Inicio</th>
                <th>Estado</th>
                <th>Firma</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($data as $row):
                $row = ReporteController::check($row);

                $activo = ($row["es_activo"] == 1);
                ?>
                <tr>
                    <td>
                        <?= $row["nombre"] . " " . $row["apellido"] ?>
                    </td>
                    <td>
                        <?= $row["puesto"] ?>
                    </td>
                    <td>$
                        <?= $row["salario"] ?>
                    </td>
                    <td>
                        <?= $row["fecha_inicio"] ?>
                    </td>

                    <td class="<?= $activo ? 'ok' : 'bad' ?>">
                        <?= $activo ? "Activo 🟢" : "Inactivo 🔴" ?>
                    </td>

                    <td>
                        <span class="<?= $activo ? 'ok' : 'bad' ?>">
                            <?= $activo ? "Firma OK" : "Alterado" ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
</div>

<?php
$content = ob_get_clean();
include "views/layout.php";
?>