<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Patient;
use App\Models\Evolution;

class EvolutionController
{
    public function index(): void
    {
        Auth::requireAuth();
        $patients = Patient::all();
        $patientId = (int) ($_GET['patient_id'] ?? 0);
        $evolutions = $patientId ? Evolution::byPatient($patientId) : [];
        $user = Auth::user();
        require __DIR__ . '/../Views/evolutions/index.php';
    }

    public function store(): void
    {
        Auth::requireAuth();
        $_POST['created_by'] = Auth::user()['id'];
        Evolution::create($_POST);
        header('Location: /evolutions?patient_id=' . $_POST['patient_id']);
        exit;
    }
}
