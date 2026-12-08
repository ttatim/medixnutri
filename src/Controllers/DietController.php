<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Patient;
use App\Models\Diet;

class DietController
{
    public function index(): void
    {
        Auth::requireAuth();
        $patients = Patient::all();
        $patientId = (int) ($_GET['patient_id'] ?? 0);
        $diets = $patientId ? Diet::byPatient($patientId) : [];
        $user = Auth::user();
        require __DIR__ . '/../Views/diets/index.php';
    }

    public function store(): void
    {
        Auth::requireAuth();
        $_POST['created_by'] = Auth::user()['id'];
        Diet::create($_POST);
        header('Location: /diets?patient_id=' . $_POST['patient_id']);
        exit;
    }

    public function pdf(): void
    {
        Auth::requireAuth();
        $id = (int) ($_GET['id'] ?? 0);
        $diet = Diet::find($id);
        if (!$diet) {
            die('Dieta não encontrada.');
        }

        $fpdfPath = __DIR__ . '/../../lib/fpdf.php';
        if (!file_exists($fpdfPath)) {
            die('Biblioteca FPDF não encontrada. Coloque o arquivo fpdf.php na pasta lib/.');
        }

        require_once $fpdfPath;
        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Plano Alimentar - MedixNutri', 0, 1, 'C');
        $pdf->Ln(10);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 8, 'Paciente: ' . $diet['patient_name'], 0, 1);
        $pdf->Cell(0, 8, 'Data: ' . date('d/m/Y H:i', strtotime($diet['diet_date'])), 0, 1);
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 8, 'Alimentos:', 0, 1);
        $pdf->SetFont('Arial', '', 11);
        $pdf->MultiCell(0, 7, $diet['foods']);
        $pdf->Output('I', 'dieta_' . $id . '.pdf');
    }
}
