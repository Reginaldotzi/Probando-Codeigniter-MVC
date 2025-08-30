<!DOCTYPE html>
<html>
<head>
    <title>Lista de Alumnos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

    <nav>
      <div class="nav-wrapper">
        <a href="#" class="brand-logo" style="padding-left: 20px;">Mi Proyecto</a>
        <ul id="nav-mobile" class="right hide-on-med-and-down">
          <li><a href="<?= base_url('alumnos') ?>">Alumnos</a></li>
          <li><a href="<?= base_url('cursos') ?>">Cursos</a></li>
        </ul>
      </div>
    </nav>

    <div class="container">
        <h4>Alumnos
            <a class="btn-floating btn-large waves-effect waves-light green right" href="<?= site_url('alumnos/create') ?>">
                <i class="material-icons">add</i>
            </a>
        </h4>

        <table class="striped highlight responsive-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Móvil</th>
                    <th>Acciones CRUD</th>
                    <th>Asignar Cursos</th> 
                    <th>Ver Cursos</th>   
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td><?= $alumno['alumno'] ?></td>
                    <td><?= $alumno['nombre'] ?></td>
                    <td><?= $alumno['apellido'] ?></td>
                    <td><?= $alumno['movil'] ?></td>
                    <td>
                        <a class="btn-floating waves-effect waves-light blue" href="<?= site_url('alumnos/edit/' . $alumno['alumno']) ?>"><i class="material-icons">edit</i></a>
                        <a class="btn-floating waves-effect waves-light red" href="<?= site_url('alumnos/delete/' . $alumno['alumno']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')"><i class="material-icons">delete</i></a>
                    </td>
                    <td>
                        <a href="#modal-asignar" 
                           class="btn-floating modal-trigger btn-asignar <?= $alumno['tiene_cursos'] ? 'teal' : 'blue' ?>"
                           data-alumno-id="<?= $alumno['alumno'] ?>"
                           data-alumno-nombre="<?= $alumno['nombre'] ?>">
                            <i class="material-icons">add_task</i>
                        </a>
                    </td>
                    <td>
                        <a href="#modal-ver" 
                           class="btn-floating modal-trigger green btn-ver"
                           data-alumno-id="<?= $alumno['alumno'] ?>"
                           data-alumno-nombre="<?= $alumno['nombre'] ?>">
                            <i class="material-icons">visibility</i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="modal-asignar" class="modal">
        <div class="modal-content">
            <h4>Asignar Cursos a <span id="nombre-alumno-modal"></span></h4>
            <form id="form-asignar">
                <input type="hidden" name="alumno_id" id="alumno_id_modal">
                <div id="lista-cursos-checkbox">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" id="btn-guardar-asignacion" class="modal-close waves-effect waves-green btn">Guardar</button>
            <a href="#!" class="modal-close waves-effect waves-green btn-flat">Cancelar</a>
        </div>
    </div>
    
    <div id="modal-ver" class="modal">
        <div class="modal-content">
            <h4>Cursos Asignados a <span id="nombre-alumno-ver-modal"></span></h4>
            <ul id="lista-cursos-asignados" class="collection">
            </ul>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-green btn-flat">Cerrar</a>
        </div>
    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        var modals = document.querySelectorAll('.modal');
        M.Modal.init(modals);
    

        document.querySelectorAll('.btn-asignar').forEach(button => {
            button.addEventListener('click', function() {
                var alumnoId = this.dataset.alumnoId;
                var alumnoNombre = this.dataset.alumnoNombre;
    
                document.getElementById('alumno_id_modal').value = alumnoId;
                document.getElementById('nombre-alumno-modal').innerText = alumnoNombre;
                

                fetch('<?= base_url('alumnos/cursosParaAsignar/') ?>' + alumnoId)
                    .then(response => response.json())
                    .then(data => {
                        let container = document.getElementById('lista-cursos-checkbox');
                        container.innerHTML = ''; 
                        data.cursos.forEach(curso => {
                            let checked = data.asignados.includes(curso.curso) ? 'checked' : '';
                            container.innerHTML += `
                                <p>
                                    <label>
                                        <input type="checkbox" name="cursos[]" value="${curso.curso}" ${checked} />
                                        <span>${curso.nombre}</span>
                                    </label>
                                </p>
                            `;
                        });
                    });
            });
        });
    
        document.getElementById('btn-guardar-asignacion').addEventListener('click', function() {
            var form = document.getElementById('form-asignar');
            var formData = new FormData(form);
            
            fetch('<?= base_url('alumnos/guardarAsignacion') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    M.toast({html: 'Asignación guardada correctamente'});
                    location.reload(); 
                } else {
                    M.toast({html: 'Error al guardar'});
                }
            });
        });
    

        document.querySelectorAll('.btn-ver').forEach(button => {
            button.addEventListener('click', function() {
                var alumnoId = this.dataset.alumnoId;
                var alumnoNombre = this.dataset.alumnoNombre;
                document.getElementById('nombre-alumno-ver-modal').innerText = alumnoNombre;
    
                fetch('<?= base_url('alumnos/cursosAsignados/') ?>' + alumnoId)
                    .then(response => response.json())
                    .then(data => {
                        let list = document.getElementById('lista-cursos-asignados');
                        list.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(curso => {
                                list.innerHTML += `<li class="collection-item"><div>${curso.nombre}<span class="secondary-content">${curso.profesor}</span></div></li>`;
                            });
                        } else {
                            list.innerHTML = '<li class="collection-item">Este alumno no tiene cursos asignados.</li>';
                        }
                    });
            });
        });
    });
    </script>
</body>
</html>