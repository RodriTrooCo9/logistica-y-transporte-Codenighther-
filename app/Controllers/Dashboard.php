<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $mascotaModel = new \App\Models\MascotaModel();
        
        $data = [
            'total_mascotas' => $mascotaModel->countAllResults(),
            'recent_mascotas' => $mascotaModel->orderBy('created_at', 'DESC')->findAll(5),
            // You might want to add Enfermedades stats here later
        ];

        return view('dashboard/index', $data);
    }
}
