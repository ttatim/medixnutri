<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Patient;

class PatientController
{
    public function index(): void
    {
        Auth::requireAuth();
        $patients = Patient::all();
        $user = Auth::user();
        require __DIR__ . '/../Views/patients/index.php';
    }

    public function create(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        require __DIR__ . '/../Views/patients/create.php';
    }

    public function store(): void
    {
        Auth::requireAuth();
        Patient::create($_POST);
        header('Location: /patients');
        exit;
    }

    public function edit(): void
    {
        Auth::requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $patient = Patient::find($id);
        if (!$patient) {
            header('Location: /patients');
            exit;
        }
        $user = Auth::user();
        require __DIR__ . '/../Views/patients/edit.php';
    }

    public function update(): void
    {
        Auth::requireAuth();
        $id = (int) ($_POST['id'] ?? 0);
        Patient::update($id, $_POST);
        header('Location: /patients');
        exit;
    }
}
