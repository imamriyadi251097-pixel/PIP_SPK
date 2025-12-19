<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ResultModel;
use App\Models\StudentModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Reports extends BaseController
{
    protected $resultModel;
    protected $studentModel;

    public function __construct()
    {
        $this->resultModel  = new ResultModel();
        $this->studentModel = new StudentModel();
    }

    /**
     * Halaman utama menampilkan daftar hasil SAW
     */
    public function index()
    {
        $results = $this->resultModel->orderBy('ranking', 'ASC')->findAll();

        foreach ($results as &$r) {
            $student = $this->studentModel->find($r['student_id']);
            $r['nisn']  = $student['nisn'] ?? '-';
            $r['name']  = $student['name'] ?? '-';
            $r['kelas'] = $student['kelas'] ?? '-';
        }

        return view('reports/index', ['results' => $results]);
    }

    /**
     * Cetak SK PIP PDF dengan Dompdf
     */
    public function skpip()
    {
        $results = $this->resultModel->orderBy('ranking', 'ASC')->findAll();

        foreach ($results as &$r) {
            $student   = $this->studentModel->find($r['student_id']);
            $r['nisn'] = $student['nisn'] ?? '-';
            $r['name'] = $student['name'] ?? '-';
            $r['kelas'] = $student['kelas'] ?? '-';
        }

        // Hitung kuota 30% terbaik
        $total = count($results);
        $batasLayak = ceil($total * 0.3);

        // Pisahkan siswa layak & tidak layak
        $layak = array_filter($results, fn($r) => $r['ranking'] <= $batasLayak);
        $tidakLayak = array_filter($results, fn($r) => $r['ranking'] > $batasLayak);

        // Load Dompdf untuk PDF
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml(view('reports/skpip', [
            'layak' => $layak,
            'tidakLayak' => $tidakLayak,
            'kepalaSekolah' => 'Drs. H. Ahmad Suryadi, M.Pd.',
            'tanggal' => date('d-m-Y')
        ]));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('SK_PIP.pdf', ['Attachment' => false]);
    }

    /**
     * Export data Excel format Dapodik
     */
    public function excel_dapodik()
    {
        $results = $this->resultModel->orderBy('ranking', 'ASC')->findAll();

        foreach ($results as &$r) {
            $student = $this->studentModel->find($r['student_id']);
            $r['nisn']  = $student['nisn'] ?? '-';
            $r['name']  = $student['name'] ?? '-';
            $r['kelas'] = $student['kelas'] ?? '-';
        }

        $total = count($results);
        $batasLayak = ceil($total * 0.3);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header Excel
        $sheet->fromArray(
            ['No', 'NISN', 'Nama', 'Kelas', 'Nilai SAW', 'Ranking', 'Status PIP'],
            null,
            'A1'
        );

        $row = 2;
        $no = 1;
        foreach ($results as $r) {
            $status = ($r['ranking'] <= $batasLayak) ? 'LAYAK' : 'TIDAK LAYAK';
            $sheet->fromArray([
                $no++,
                $r['nisn'],
                $r['name'],
                $r['kelas'],
                number_format($r['score'], 2),
                $r['ranking'],
                $status
            ], null, "A$row");
            $row++;
        }

        // Auto size column
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output Excel
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="SK_PIP_Dapodik.xlsx"');
        $writer->save('php://output');
        exit;
    }
}
