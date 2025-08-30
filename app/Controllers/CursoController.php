<?php

namespace App\Controllers;

use App\Models\CursoModel;
use CodeIgniter\Controller;

class CursoController extends Controller
{
    protected $cursoModel;

    public function __construct()
    {
        $this->cursoModel = new CursoModel();
    }

    public function index()
    {
        $data['cursos'] = $this->cursoModel->findAll();
        $data['titulo'] = "Listado de cursos";
        return view('cursos/index', $data);
    }

     public function new()
    {
        return view('cursos/new');
    }

    // Guarda el nuevo curso en la base de datos
    public function create()
    {
        $cursoModel = new CursoModel();
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor')
        ];
        $cursoModel->insert($data);
        return redirect()->to(base_url('cursos')); // Redirige a la lista de cursos
    }

    // Muestra el formulario de edición con los datos del curso seleccionado
    public function edit($id)
    {
        $cursoModel = new CursoModel();
        $data['curso'] = $cursoModel->find($id);
        return view('cursos/edit', $data);
    }

    // Actualiza los datos del curso en la base de datos
    public function update($id)
    {
        $cursoModel = new CursoModel();
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor')
        ];
        $cursoModel->update($id, $data);
        return redirect()->to(base_url('cursos'));
    }

    // Elimina un curso de la base de datos
    public function delete($id)
    {
        $cursoModel = new CursoModel();
        $cursoModel->delete($id);
        return redirect()->to(base_url('cursos'));
    }

}

?>