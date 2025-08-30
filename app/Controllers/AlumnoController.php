<?php

namespace App\Controllers;
use App\Models\AlumnoModel;
use App\Models\CursoModel;
use App\Models\DetalleAlumnoCursoModel;
use CodeIgniter\Controller;

class AlumnoController extends Controller
{
    protected $alumnoModel;

    public function __construct()
    {
        $this->alumnoModel = new AlumnoModel();
    }

public function index()
{
    $alumnoModel = new AlumnoModel();
    $detalleModel = new DetalleAlumnoCursoModel();
    
    $alumnos = $alumnoModel->findAll();

    foreach ($alumnos as &$alumno) {
        $asignaciones = $detalleModel->where('id_alumno', $alumno['alumno'])->countAllResults();
        $alumno['tiene_cursos'] = $asignaciones > 0;
    }

    $data['alumnos'] = $alumnos;
    return view('alumnos/index', $data);
}

    public function create()
    {
        return view('alumnos/create');
    }

    public function store()
    {
        $datos = [
            'nombre'         => $this->request->getPost('nombre'),
            'apellido'       => $this->request->getPost('apellido'),
            'direccion'      => $this->request->getPost('direccion'),
            'movil'          => $this->request->getPost('movil'),
            'email'          => $this->request->getPost('email'),
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'user'           => 'admin', 
            'inactivo'       => 0,
        ];
        $this->alumnoModel->save($datos);

        return redirect()->to('/alumnos');
    }

    public function edit($id)
    {
        $data['alumno'] = $this->alumnoModel->find($id);
        return view('alumnos/edit', $data);
    }

    public function update($id)
    {
        $this->alumnoModel->update($id, [
            'nombre'    => $this->request->getPost('nombre'),
            'apellido'  => $this->request->getPost('apellido'),
            'direccion' => $this->request->getPost('direccion'),
            'movil'     => $this->request->getPost('movil'),
            'email'     => $this->request->getPost('email'),
            'user'      => 'admin', 
            'inactivo'  => $this->request->getPost('inactivo') ?? 0,
        ]);

        return redirect()->to('/alumnos');
    }

    public function delete($id)
    {
        $this->alumnoModel->delete($id);
        return redirect()->to('/alumnos');
    }

    // Devuelve una lista de todos los cursos y los que ya tiene asignado un alumno
public function getCursosParaAsignar($id_alumno)
{
    $cursoModel = new CursoModel();
    $detalleModel = new DetalleAlumnoCursoModel();

    $todosLosCursos = $cursoModel->findAll();
    $cursosAsignados = $detalleModel->where('id_alumno', $id_alumno)->findAll();
    
    $asignadosIds = array_column($cursosAsignados, 'id_curso');

    return $this->response->setJSON([
        'cursos' => $todosLosCursos,
        'asignados' => $asignadosIds
    ]);
}

public function guardarAsignacion()
{
    $detalleModel = new DetalleAlumnoCursoModel();
    $id_alumno = $this->request->getPost('alumno_id');
    $cursos = $this->request->getPost('cursos');

    $detalleModel->where('id_alumno', $id_alumno)->delete();

    if (!empty($cursos)) {
        foreach ($cursos as $id_curso) {
            $detalleModel->insert([
                'id_alumno' => $id_alumno,
                'id_curso' => $id_curso
            ]);
        }
    }
    
    return $this->response->setJSON(['status' => 'success']);
}

public function getCursosAsignados($id_alumno)
{
    $db = \Config\Database::connect();
    $builder = $db->table('detalle_alumno_curso as dac');
    $builder->select('c.nombre, c.profesor');
    $builder->join('cursos as c', 'c.curso = dac.id_curso');
    $builder->where('dac.id_alumno', $id_alumno);
    $query = $builder->get();

    return $this->response->setJSON($query->getResult());
}

}
