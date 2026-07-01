<?php ob_start(); ?>

<div class="card">
    <h3>💼 Registro de Perfil Laboral</h3>

    <form method="POST" action="index.php?page=guardar_perfil">

        <div class="grid">

            <div>
                <label>ID Colaborador</label>
                <input name="colaborador_id" required>
            </div>

            <div>
                <label>Puesto</label>
                <input name="puesto" required>
            </div>

            <div>
                <label>Salario</label>
                <input name="salario" required>
            </div>

            <div>
                <label>Fecha Inicio</label>
                <input type="date" name="fecha_inicio" required>
            </div>

            <div>
                <label>Fecha Fin</label>
                <input type="date" name="fecha_fin">
            </div>

            <div>
                <label>Estado</label>
                <select name="es_activo">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>

            <div>
                <label>Motivo</label>
                <input name="motivo">
            </div>

        </div>

        <button class="btn">💾 Guardar Perfil</button>
    </form>
</div>

<?php
$content = ob_get_clean();
include "views/layout.php";
?>