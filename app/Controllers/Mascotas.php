<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MascotaModel;

class Mascotas extends BaseController
{
    protected $mascotaModel;

    public function __construct()
    {
        $this->mascotaModel = new MascotaModel();
    }

    public function index()
    {
        // Join with duenos to get owner name
        $data['mascotas'] = $this->mascotaModel->select('mascotas.*, duenos.nombre as dueno_nombre, duenos.apellido as dueno_apellido')
                                                ->join('duenos', 'duenos.id = mascotas.dueno_id', 'left')
                                                ->findAll();
        return view('mascotas/index', $data);
    }

    public function new()
    {
        $duenoModel = new \App\Models\DuenoModel();
        $data['duenos'] = $duenoModel->findAll();
        return view('mascotas/create', $data);
    }

    public function create()
    {
        $data = $this->request->getPost();
        if ($this->mascotaModel->save($data)) {
            return redirect()->to('/mascotas')->with('message', 'Mascota creada correctamente');
        }
        // Reload duenos on error
        $duenoModel = new \App\Models\DuenoModel();
        return redirect()->back()->withInput()->with('errors', $this->mascotaModel->errors())->with('duenos', $duenoModel->findAll());
    }

    public function edit($id = null)
    {
        $data['mascota'] = $this->mascotaModel->find($id);
        if (empty($data['mascota'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mascota no encontrada: ' . $id);
        }
        
        $duenoModel = new \App\Models\DuenoModel();
        $data['duenos'] = $duenoModel->findAll();
        
        return view('mascotas/edit', $data);
    }

    public function update($id = null)
    {
        $data = $this->request->getPost();
        // Handle ID in data or update method
        if ($this->mascotaModel->update($id, $data)) {
            return redirect()->to('/mascotas')->with('message', 'Mascota actualizada correctamente');
        }
        return redirect()->back()->withInput()->with('errors', $this->mascotaModel->errors());
    }

    public function delete($id = null)
    {
        $this->mascotaModel->delete($id);
        return redirect()->to('/mascotas')->with('message', 'Mascota eliminada correctamente');
    }
}
