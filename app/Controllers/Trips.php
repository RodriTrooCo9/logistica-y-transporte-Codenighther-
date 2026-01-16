<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Trips extends ResourceController
{
    protected $modelName = 'App\Models\ViajeModel';
    protected $format    = 'json';

    public function index()
    {
        return view('trips/index', ['trips' => $this->model->findAll()]);
    }
    /**
     * Return the properties of a resource object
     *
     * @return mixed
     */
    public function show($id = null)
    {
        return redirect()->to('/trips');
    }

    /**
     * Return a new resource object, with default properties
     *
     * @return mixed
     */
    public function new()
    {
        $vehiculoModel = new \App\Models\VehiculoModel();
        $estadoModel = new \App\Models\EstadoViajeModel();
        
        $data['vehiculos'] = $vehiculoModel->findAll();
        $data['estados'] = $estadoModel->findAll();
        
        return view('trips/create', $data);
    }

    /**
     * Create a new resource object, from "posted" parameters
     *
     * @return mixed
     */
    public function create()
    {
        $rules = [
            'origen' => 'required|min_length[3]',
            'destino' => 'required|min_length[3]',
            'vehiculo_id' => 'required|numeric',
            'estado_id' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert([
            'origen' => $this->request->getPost('origen'),
            'destino' => $this->request->getPost('destino'),
            'vehiculo_id' => $this->request->getPost('vehiculo_id'),
            'estado_id' => $this->request->getPost('estado_id'),
            'fecha' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/trips')->with('message', 'Viaje creado correctamente');
    }

    /**
     * Return the editable properties of a resource object
     *
     * @return mixed
     */
    public function edit($id = null)
    {
        $trip = $this->model->find($id);
        if (!$trip) {
            return redirect()->to('/trips')->with('error', 'Viaje no encontrado');
        }

        $vehiculoModel = new \App\Models\VehiculoModel();
        $estadoModel = new \App\Models\EstadoViajeModel();
        
        $data['vehiculos'] = $vehiculoModel->findAll();
        $data['estados'] = $estadoModel->findAll();
        $data['trip'] = $trip;

        return view('trips/edit', $data);
    }

    /**
     * Add or update a model resource, from "posted" properties
     *
     * @return mixed
     */
    public function update($id = null)
    {
        $rules = [
            'origen' => 'required|min_length[3]',
            'destino' => 'required|min_length[3]',
            'vehiculo_id' => 'required|numeric',
            'estado_id' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'origen' => $this->request->getRawInput()['origen'] ?? $this->request->getPost('origen'),
            'destino' => $this->request->getRawInput()['destino'] ?? $this->request->getPost('destino'),
            'vehiculo_id' => $this->request->getRawInput()['vehiculo_id'] ?? $this->request->getPost('vehiculo_id'),
            'estado_id' => $this->request->getRawInput()['estado_id'] ?? $this->request->getPost('estado_id'),
        ]);

        return redirect()->to('/trips')->with('message', 'Viaje actualizado correctamente');
    }

    /**
     * Delete the designated resource object from the model
     *
     * @return mixed
     */
    public function delete($id = null)
    {
        $this->model->delete($id);
        return redirect()->to('/trips')->with('message', 'Viaje eliminado');
    }
}
