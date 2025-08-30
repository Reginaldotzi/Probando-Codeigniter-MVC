<?= $this->include('template/header'); ?>

<h4>
    Lista de Cursos
    <a href="<?= base_url('cursos/new') ?>" class="btn-floating btn-large waves-effect waves-light red right">
        <i class="material-icons">add</i>
    </a>
</h4>

<table class="striped highlight responsive-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Profesor</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cursos as $row): ?>
        <tr>
            <td><?= $row['curso'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['profesor'] ?></td>
            <td><?= $row['inactivo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a class="btn-floating blue" href="<?= base_url('cursos/edit/' . $row['curso']) ?>">
                    <i class="material-icons">edit</i>
                </a>
                
                <a class="btn-floating red" href="<?= base_url('cursos/delete/' . $row['curso']) ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar este curso?')">
                    <i class="material-icons">delete</i>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?= $this->include('template/footer'); ?>