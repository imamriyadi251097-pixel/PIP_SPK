<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\CriteriaModel;
use App\Models\ScoreModel;
use App\Models\ResultModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Proteksi login
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $studentModel  = new StudentModel();
        $criteriaModel = new CriteriaModel();
        $scoreModel    = new ScoreModel();
        $resultModel   = new ResultModel();

        $data = [
            'totalSiswa'    => $studentModel->countAllResults(),
            'totalKriteria' => $criteriaModel->countAllResults(),
            'nilaiTerinput' => $scoreModel->countAllResults(),
            'hasilSaw'      => $resultModel->countAllResults(),
        ];

        $topResults = $resultModel
            ->select('students.name as student_name, results.score')
            ->join('students', 'students.id = results.student_id')
            ->orderBy('results.score', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $data['topPerformer'] = $topResults[0] ?? [
            'student_name' => '-',
            'score'        => 0
        ];

        $data['chartLabels'] = array_column($topResults, 'student_name');
        $data['chartData']   = array_column($topResults, 'score');

        // ⬇️ INI FIX UTAMA
        return view('dashboard', $data);
    }
}
