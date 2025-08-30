<?= $this->include('template/header'); ?>

<h2>Agregar Nuevo Curso</h2>

<form action="<?= base_url('cursos/create') ?>" method="post">
    <div class="input-field">
        <input type="text" name="nombre" id="nombre" required>
        <label for="nombre">Nombre del Curso</label>
    </div>
    <div class="input-field">
        <input type="text" name="profesor" id="profesor" required>
        <label for="profesor">Profesor</label>
    </div>
    <button type="submit" class="btn">Guardar</button>
    <a href="<?= base_url('cursos') ?>" class="btn grey">Cancelar</a>
</form>

<?= $this->include('template/footer'); ?>