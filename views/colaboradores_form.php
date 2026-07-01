<?php ob_start(); ?>

<div class="card">
    <h3>🧑 Registro de Colaborador</h3>

    <form method="POST" action="index.php?page=guardar_colaborador">

        <div class="grid">

            <div>
                <label>Identidad</label>
                <input name="identidad" required>
            </div>

            <div>
                <label>Nombre</label>
                <input name="nombre" required>
            </div>

            <div>
                <label>Apellido</label>
                <input name="apellido" required>
            </div>

            <div>
                <label>Edad</label>
                <input type="number" name="edad" required>
            </div>

            <div>
                <label>Tipo de Sangre</label>
                <select name="tipo_sangre">
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>O+</option>
                    <option>O-</option>
                </select>
            </div>

            <div>
                <label>Sexo</label>
                <select name="sexo">
                    <option>Masculino</option>
                    <option>Femenino</option>
                </select>
            </div>

            <div>
                <label>Nacionalidad</label>
                <input name="nacionalidad">
            </div>

            <div>
                <label>Ruta</label>
                <select name="ruta">
                    <option>Panamá Este</option>
                    <option>Panamá Oeste</option>
                    <option>Panamá Norte</option>
                </select>
            </div>

            <div>
                <label>Correo</label>
                <input type="email" name="correo">
            </div>

            <div>
                <label>Celular</label>
                <input name="celular">
            </div>

        </div>

        <button class="btn">💾 Guardar Colaborador</button>
    </form>
</div>

<?php
$content = ob_get_clean();
include "views/layout.php";
?>