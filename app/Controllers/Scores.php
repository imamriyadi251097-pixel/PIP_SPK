<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\CriteriaModel;
use App\Models\ScoreModel;

class Scores extends BaseController
{
    public function index()
    {
        $students = (new StudentModel())->findAll();
        $criteria = (new CriteriaModel())->findAll();

        $scoreModel = new ScoreModel();
        $scores = [];
        foreach ($scoreModel->findAll() as $row) {
            $scores[$row['student_id']][$row['criterion_id']] = $row['value'];
        }

        return view('scores/index', compact('students', 'criteria', 'scores'));
    }

    public function save()
    {
        $scoreModel = new ScoreModel();
        $postScores = $this->request->getPost('scores');

        if ($postScores && is_array($postScores)) {
            foreach ($postScores as $student_id => $criteria) {
                foreach ($criteria as $criterion_id => $value) {
                    // Bersihkan format Rupiah & Persen
                    $value = str_replace(['.', '%'], '', $value);
                    $value = floatval($value);

                    // Cek apakah record sudah ada
                    $existing = $scoreModel->where('student_id', $student_id)
                        ->where('criterion_id', $criterion_id)
                        ->first();

                    if ($existing) {
                        $scoreModel->update($existing['id'], ['value' => $value]);
                    } else {
                        $scoreModel->insert([
                            'student_id'   => $student_id,
                            'criterion_id' => $criterion_id,
                            'value'        => $value
                        ]);
                    }
                }
            }
        }

        return redirect()->to('/scores')->with('success', 'Penilaian berhasil disimpan!');
    }
}
