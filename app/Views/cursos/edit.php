<?= $this->include('template/header'); ?>


<h2>Editar Curso</h2>

<form action="<?= base_url('cursos/update/' . $curso['curso']) ?>" method="post">
    <div class="input-field">
        <input type="text" name="nombre" id="nombre" value="<?= esc($curso['nombre']) ?>" required>
        <label for="nombre">Nombre del Curso</label>
    </div>
    <div class="input-field">
        <input type="text" name="profesor" id="profesor" value="<?= esc($curso['profesor']) ?>" required>
        <label for="profesor">Profesor</label>
    </div>
    <button type="submit" class="btn">Actualizar</button>
    <a href="<?= base_url('cursos') ?>" class="btn grey">Cancelar</a>
</form>

<?= $this->include('template/footer'); ?>