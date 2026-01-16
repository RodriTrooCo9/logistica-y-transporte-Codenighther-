<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EnfermedadModel;

class Enfermedades extends BaseController
{
    protected $enfermedadModel;

    public function __construct()
    {
        $this->enfermedadModel = new EnfermedadModel();
    }

    public function index()
    {
        $data['enfermedades'] = $this->enfermedadModel->findAll();
        return view('enfermedades/index', $data);
    }

    public function new()
    {
        return view('enfermedades/create');
    }

    public function create()
    {
        $data = $this->request->getPost();
        if ($this->enfermedadModel->save($data)) {
            return redirect()->to('/enfermedades')->with('message', 'Enfermedad creada correctamente');
        }
        return redirect()->back()->withInput()->with('errors', $this->enfermedadModel->errors());
    }

    public function edit($id = null)
    {
        $data['enfermedad'] = $this->enfermedadModel->find($id);
        if (empty($data['enfermedad'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Enfermedad no encontrada: ' . $id);
        }
        return view('enfermedades/edit', $data);
    }

    public function update($id = null)
    {
        $data = $this->request->getPost();
        if ($this->enfermedadModel->update($id, $data)) {
            return redirect()->to('/enfermedades')->with('message', 'Enfermedad actualizada correctamente');
        }
        return redirect()->back()->withInput()->with('errors', $this->enfermedadModel->errors());
    }

    public function delete($id = null)
    {
        $this->enfermedadModel->delete($id);
        return redirect()->to('/enfermedades')->with('message', 'Enfermedad eliminada correctamente');
    }
}
