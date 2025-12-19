<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\CriteriaModel;
use App\Models\ScoreModel;
use App\Models\ResultModel;

class Saw extends BaseController
{
    public function index()
    {
        $studentModel  = new StudentModel();
        $criteriaModel = new CriteriaModel();
        $scoreModel    = new ScoreModel();
        $resModel      = new ResultModel();

        $students = $studentModel->findAll();
        $criteria = $criteriaModel->findAll();
        $scores   = $scoreModel->findAll();

        // ===============================
        // 1. Matriks Nilai
        // ===============================
        $matrix = [];
        foreach ($students as $st) {
            foreach ($criteria as $c) {
                $matrix[$st['id']][$c['id']] = 0;
            }
        }

        foreach ($scores as $s) {
            $matrix[$s['student_id']][$s['criterion_id']] = (float)$s['value'];
        }

        // ===============================
        // 2. Normalisasi SAW
        // ===============================
        $normal = [];
        foreach ($criteria as $c) {
            $values = [];
            foreach ($students as $st) {
                $values[] = $matrix[$st['id']][$c['id']];
            }

            $max = max($values);
            $min = min(array_filter($values)); // buang nilai 0

            foreach ($students as $st) {
                $value = $matrix[$st['id']][$c['id']];

                if ($c['type'] === 'benefit') {
                    $normal[$st['id']][$c['id']] = ($max > 0)
                        ? $value / $max
                        : 0;
                } else {
                    $normal[$st['id']][$c['id']] = ($value > 0 && $min > 0)
                        ? $min / $value
                        : 0;
                }
            }
        }

        // ===============================
        // 3. Hitung Skor Akhir
        // ===============================
        $results = [];
        foreach ($students as $st) {
            $sum = 0;
            foreach ($criteria as $c) {
                $sum += $c['weight'] * $normal[$st['id']][$c['id']];
            }
            $results[$st['id']] = $sum;
        }

        // ===============================
        // 4. Ranking + Status PIP
        // ===============================
        $KUOTA_PIP     = 30;   // bisa dipindah ke setting
        $THRESHOLD_PIP = 0.65;

        $resModel->truncate();
        arsort($results);

        $rank = 1;
        $saveData = [];
        foreach ($results as $student_id => $score) {
            $status = ($rank <= $KUOTA_PIP && $score >= $THRESHOLD_PIP)
                ? 'LAYAK'
                : 'TIDAK LAYAK';

            $saveData[] = [
                'student_id' => $student_id,
                'score'      => round($score, 6),
                'ranking'    => $rank,
                'status'     => $status
            ];
            $rank++;
        }
        $resModel->insertBatch($saveData);

        // ===============================
        // 5. Mapping untuk View
        // ===============================
        $studentMap = [];
        foreach ($students as $st) {
            $studentMap[$st['id']] = $st['name'];
        }

        $fullResults = [];
        foreach ($resModel->findAll() as $r) {
            $fullResults[] = [
                'student_name' => $studentMap[$r['student_id']] ?? 'N/A',
                'score'        => $r['score'],
                'ranking'      => $r['ranking'],
                'status'       => $r['status']
            ];
        }

        return view('saw/index', [
            'results'   => $fullResults,
            'kuota'     => $KUOTA_PIP,
            'threshold' => $THRESHOLD_PIP
        ]);
    }
}
