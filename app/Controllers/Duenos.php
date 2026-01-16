<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DuenoModel;

class Duenos extends BaseController
{
    protected $duenoModel;

    public function __construct()
    {
        $this->duenoModel = new DuenoModel();
    }

    public function index()
    {
        $data['duenos'] = $this->duenoModel->findAll();
        return view('duenos/index', $data);
    }

    public function new()
    {
        return view('duenos/create');
    }

    public function create()
    {
        $data = $this->request->getPost();
        if ($this->duenoModel->save($data)) {
            return redirect()->to('/duenos')->with('message', 'Dueño creado correctamente');
        }
        return redirect()->back()->withInput()->with('errors', $this->duenoModel->errors());
    }

    public function edit($id = null)
    {
        $data['dueno'] = $this->duenoModel->find($id);
        if (empty($data['dueno'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Dueño no encontrado: ' . $id);
        }
        return view('duenos/edit', $data);
    }

    public function update($id = null)
    {
        $data = $this->request->getPost();
        if ($this->duenoModel->update($id, $data)) {
            return redirect()->to('/duenos')->with('message', 'Dueño actualizado correctamente');
        }
        return redirect()->back()->withInput()->with('errors', $this->duenoModel->errors());
    }

    public function delete($id = null)
    {
        $this->duenoModel->delete($id);
        return redirect()->to('/duenos')->with('message', 'Dueño eliminado correctamente');
    }
}
