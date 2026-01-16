<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Vehicles extends ResourceController
{
    protected $modelName = 'App\Models\VehiculoModel';
    protected $format    = 'json';

    public function index()
    {
        // For web view
        $data['vehicles'] = $this->model->findAll();
        // Since we are doing a web app, not API, we should return view not JSON by default if accessing via browser.
        // ResourceController defaults to API style often if format is json?
        // Actually it's better to extend BaseController for Web CRUD usually.
        // But ResourceController is fine if we return views in methods.
        
        return view('vehicles/index', $data);
    }
    
    /**
     * Return the properties of a resource object
     *
     * @return mixed
     */
    public function show($id = null)
    {
        // Not used in this simple app, redirected to index or ignored
        return redirect()->to('/vehicles');
    }

    /**
     * Return a new resource object, with default properties
     *
     * @return mixed
     */
    public function new()
    {
        $tipoModel = new \App\Models\TipoVehiculoModel();
        $data['tipos'] = $tipoModel->findAll();
        
        return view('vehicles/create', $data);
    }

    /**
     * Create a new resource object, from "posted" parameters
     *
     * @return mixed
     */
    public function create()
    {
        $rules = [
            'matricula' => 'required|is_unique[vehiculos.matricula]|min_length[3]',
            'capacidad' => 'required|numeric',
            'tipo_id'   => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert([
            'matricula' => $this->request->getPost('matricula'),
            'capacidad' => $this->request->getPost('capacidad'),
            'tipo_id'   => $this->request->getPost('tipo_id'),
        ]);

        return redirect()->to('/vehicles')->with('message', 'Vehículo creado correctamente');
    }

    /**
     * Return the editable properties of a resource object
     *
     * @return mixed
     */
    public function edit($id = null)
    {
        $vehicle = $this->model->find($id);
        if (!$vehicle) {
            return redirect()->to('/vehicles')->with('error', 'Vehículo no encontrado');
        }

        $tipoModel = new \App\Models\TipoVehiculoModel();
        $data['tipos'] = $tipoModel->findAll();
        $data['vehicle'] = $vehicle;

        return view('vehicles/edit', $data);
    }

    /**
     * Add or update a model resource, from "posted" properties
     *
     * @return mixed
     */
    public function update($id = null)
    {
        $rules = [
            'matricula' => "required|min_length[3]|is_unique[vehiculos.matricula,id,{$id}]",
            'capacidad' => 'required|numeric',
            'tipo_id'   => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'matricula' => $this->request->getRawInput()['matricula'] ?? $this->request->getPost('matricula'),
            'capacidad' => $this->request->getRawInput()['capacidad'] ?? $this->request->getPost('capacidad'),
            'tipo_id'   => $this->request->getRawInput()['tipo_id'] ?? $this->request->getPost('tipo_id'),
        ]);

        return redirect()->to('/vehicles')->with('message', 'Vehículo actualizado correctamente');
    }

    /**
     * Delete the designated resource object from the model
     *
     * @return mixed
     */
    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('/vehicles')->with('message', 'Vehículo eliminado');
    }
}

