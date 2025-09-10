<?php
session_start();

class MautController {
    private $mautModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }
        
        require_once __DIR__ . '/../models/MautModel.php';
        $this->mautModel = new MautModel();
    }

    public function index() {
        $summary = $this->mautModel->getMautSummary();
        $availableYears = $this->mautModel->getAvailableYears();
        $hasilMautSummary = $this->mautModel->getHasilMautSummary();
        $savedResults = $this->mautModel->getAllHasilMaut();
        
        $calculations = [];
        foreach ($availableYears as $yearData) {
            $tahun = $yearData['tahun'];
            $validation = $this->mautModel->validateMautCalculation($tahun);
            $rumahSakit = $this->mautModel->getRumahSakitByTahun($tahun);
            $kriteria = $this->mautModel->getKriteriaByTahun($tahun);
            $isSaved = $this->mautModel->isHasilMautExists($tahun);
            
            $calculations[] = [
                'tahun' => $tahun,
                'validation' => $validation,
                'total_rs' => count($rumahSakit),
                'total_kriteria' => count($kriteria),
                'can_calculate' => $validation['is_valid'],
                'is_saved' => $isSaved
            ];
        }
        
        require_once __DIR__ . '/../views/maut/index.php';
    }

    public function calculate() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        $validation = $this->mautModel->validateMautCalculation($tahun);
        if (!$validation['is_valid']) {
            $errorMsg = 'Tidak dapat melakukan perhitungan: ';
            if (!$validation['bobot_balanced']) {
                $errorMsg .= 'Total bobot kriteria harus = 1.0. ';
            }
            if (!$validation['evaluasi_complete']) {
                $errorMsg .= 'Data evaluasi belum lengkap untuk semua RS dan kriteria.';
            }
            header('Location: index.php?controller=Maut&action=index&error=' . urlencode($errorMsg));
            return;
        }

        $result = $this->mautModel->calculateMaut($tahun);
        
        if (!$result) {
            header('Location: index.php?controller=Maut&action=index&error=Gagal melakukan perhitungan MAUT');
            return;
        }

        require_once __DIR__ . '/../views/maut/detail.php';
    }

    public function detail() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        $validation = $this->mautModel->validateMautCalculation($tahun);
        if (!$validation['is_valid']) {
            header('Location: index.php?controller=Maut&action=index&error=Data tidak valid untuk perhitungan MAUT');
            return;
        }

        $result = $this->mautModel->calculateMaut($tahun);
        
        if (!$result) {
            header('Location: index.php?controller=Maut&action=index&error=Gagal melakukan perhitungan MAUT');
            return;
        }

        require_once __DIR__ . '/../views/maut/detail.php';
    }

    public function exportRankingPdf() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        $result = $this->mautModel->calculateMaut($tahun);
        
        if (!$result) {
            header('Location: index.php?controller=Maut&action=index&error=Gagal melakukan perhitungan MAUT');
            return;
        }

        require_once __DIR__ . '/../vendor/autoload.php';
        
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('MAUT System');
        $pdf->SetAuthor('System');
        $pdf->SetTitle('Ranking Rumah Sakit - ' . $tahun);
        $pdf->SetSubject('Hasil Ranking MAUT');
        
        $pdf->setHeaderFont(['helvetica', '', 10]);
        $pdf->setFooterFont(['helvetica', '', 8]);
        
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        
        $pdf->SetMargins(15, 20, 15);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);
        
        $pdf->SetAutoPageBreak(TRUE, 25);
        
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        
        $pdf->AddPage();
        
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'RANKING RUMAH SAKIT', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 10, 'Tahun: ' . $tahun, 0, 1, 'C');
        $pdf->Ln(5);
        
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->Cell(15, 8, 'Rank', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Kode RS', 1, 0, 'C');
        $pdf->Cell(80, 8, 'Nama Rumah Sakit', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Nilai Utilitas', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Prioritas', 1, 1, 'C');
        
        $pdf->SetFont('helvetica', '', 9);
        foreach ($result['final_scores'] as $data) {
            $pdf->Cell(15, 6, $data['rank'], 1, 0, 'C');
            $pdf->Cell(25, 6, $data['rs_info']['kode_rs'], 1, 0, 'C');
            $pdf->Cell(80, 6, $data['rs_info']['nama_rs'], 1, 0, 'L');
            $pdf->Cell(25, 6, number_format($data['score'], 4), 1, 0, 'C');
            $pdf->Cell(25, 6, $data['priority'], 1, 1, 'C');
        }
        
        $filename = 'ranking_rumah_sakit_' . $tahun . '.pdf';
        $pdf->Output($filename, 'D');
    }

    public function exportCalculationExcel() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        $result = $this->mautModel->calculateMaut($tahun);
        
        if (!$result) {
            header('Location: index.php?controller=Maut&action=index&error=Gagal melakukan perhitungan MAUT');
            return;
        }

        require_once __DIR__ . '/../vendor/autoload.php';
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        
        $spreadsheet->getProperties()
            ->setCreator('MAUT System')
            ->setLastModifiedBy('MAUT System')
            ->setTitle('Perhitungan MAUT - ' . $tahun)
            ->setSubject('Hasil Perhitungan MAUT')
            ->setDescription('Detail perhitungan MAUT untuk tahun ' . $tahun);

        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Data Asli');
        
        $sheet1->setCellValue('A1', 'Kode RS');
        $sheet1->setCellValue('B1', 'Nama Rumah Sakit');
        $col = 'C';
        foreach ($result['kriteria'] as $kriteria) {
            $sheet1->setCellValue($col . '1', $kriteria['nama_kriteria']);
            $col++;
        }
        
        $row = 2;
        foreach ($result['calculation_steps']['original_matrix'] as $rsData) {
            $sheet1->setCellValue('A' . $row, $rsData['rs_info']['kode_rs']);
            $sheet1->setCellValue('B' . $row, $rsData['rs_info']['nama_rs']);
            $col = 'C';
            foreach ($result['kriteria'] as $kriteria) {
                $nilai = isset($rsData['nilai'][$kriteria['id']]) ? $rsData['nilai'][$kriteria['id']] : 0;
                $sheet1->setCellValue($col . $row, $nilai);
                $col++;
            }
            $row++;
        }
        
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Data Normalisasi');
        
        $sheet2->setCellValue('A1', 'Kode RS');
        $sheet2->setCellValue('B1', 'Nama Rumah Sakit');
        $col = 'C';
        foreach ($result['kriteria'] as $kriteria) {
            $sheet2->setCellValue($col . '1', $kriteria['nama_kriteria']);
            $col++;
        }
        
        $row = 2;
        foreach ($result['calculation_steps']['normalized_matrix'] as $rsData) {
            $sheet2->setCellValue('A' . $row, $rsData['rs_info']['kode_rs']);
            $sheet2->setCellValue('B' . $row, $rsData['rs_info']['nama_rs']);
            $col = 'C';
            foreach ($result['kriteria'] as $kriteria) {
                $nilai = isset($rsData['normalized'][$kriteria['id']]) ? $rsData['normalized'][$kriteria['id']] : 0;
                $sheet2->setCellValue($col . $row, number_format($nilai, 4));
                $col++;
            }
            $row++;
        }
        
        $sheet3 = $spreadsheet->createSheet();
        $sheet3->setTitle('Data Terbobot');
        
        $sheet3->setCellValue('A1', 'Kode RS');
        $sheet3->setCellValue('B1', 'Nama Rumah Sakit');
        $col = 'C';
        foreach ($result['kriteria'] as $kriteria) {
            $sheet3->setCellValue($col . '1', $kriteria['nama_kriteria'] . ' (B:' . $kriteria['bobot'] . ')');
            $col++;
        }
        
        $row = 2;
        foreach ($result['calculation_steps']['normalized_matrix'] as $rsData) {
            $sheet3->setCellValue('A' . $row, $rsData['rs_info']['kode_rs']);
            $sheet3->setCellValue('B' . $row, $rsData['rs_info']['nama_rs']);
            $col = 'C';
            foreach ($result['kriteria'] as $kriteria) {
                $nilai = isset($rsData['weighted'][$kriteria['id']]) ? $rsData['weighted'][$kriteria['id']] : 0;
                $sheet3->setCellValue($col . $row, number_format($nilai, 4));
                $col++;
            }
            $row++;
        }
        
        $sheet4 = $spreadsheet->createSheet();
        $sheet4->setTitle('Hasil Akhir');
        
        $sheet4->setCellValue('A1', 'Ranking');
        $sheet4->setCellValue('B1', 'Kode RS');
        $sheet4->setCellValue('C1', 'Nama Rumah Sakit');
        $sheet4->setCellValue('D1', 'Nilai Utilitas');
        $sheet4->setCellValue('E1', 'Prioritas');
        
        $row = 2;
        foreach ($result['final_scores'] as $data) {
            $sheet4->setCellValue('A' . $row, $data['rank']);
            $sheet4->setCellValue('B' . $row, $data['rs_info']['kode_rs']);
            $sheet4->setCellValue('C' . $row, $data['rs_info']['nama_rs']);
            $sheet4->setCellValue('D' . $row, number_format($data['score'], 4));
            $sheet4->setCellValue('E' . $row, $data['priority']);
            $row++;
        }
        
        foreach ($spreadsheet->getAllSheets() as $sheet) {
            foreach (range('A', $sheet->getHighestColumn()) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            $sheet->getStyle('1:1')->getFont()->setBold(true);
            $sheet->getStyle('1:1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle('1:1')->getFill()->getStartColor()->setARGB('FFCCCCCC');
        }
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $filename = 'perhitungan_maut_' . $tahun . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
    }

    public function exportRankingExcel() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        $result = $this->mautModel->calculateMaut($tahun);
        
        if (!$result) {
            header('Location: index.php?controller=Maut&action=index&error=Gagal melakukan perhitungan MAUT');
            return;
        }

        require_once __DIR__ . '/../vendor/autoload.php';
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        
        $spreadsheet->getProperties()
            ->setCreator('MAUT System')
            ->setLastModifiedBy('MAUT System')
            ->setTitle('Ranking Rumah Sakit - ' . $tahun)
            ->setSubject('Hasil Ranking MAUT')
            ->setDescription('Ranking rumah sakit untuk tahun ' . $tahun);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking');
        
        $sheet->setCellValue('A1', 'Ranking');
        $sheet->setCellValue('B1', 'Kode RS');
        $sheet->setCellValue('C1', 'Nama Rumah Sakit');
        $sheet->setCellValue('D1', 'Nilai Utilitas');
        $sheet->setCellValue('E1', 'Prioritas');
        
        $row = 2;
        foreach ($result['final_scores'] as $data) {
            $sheet->setCellValue('A' . $row, $data['rank']);
            $sheet->setCellValue('B' . $row, $data['rs_info']['kode_rs']);
            $sheet->setCellValue('C' . $row, $data['rs_info']['nama_rs']);
            $sheet->setCellValue('D' . $row, number_format($data['score'], 4));
            $sheet->setCellValue('E' . $row, $data['priority']);
            $row++;
        }
        
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getStyle('1:1')->getFont()->setBold(true);
        $sheet->getStyle('1:1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('1:1')->getFill()->getStartColor()->setARGB('FFCCCCCC');
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $filename = 'ranking_rumah_sakit_' . $tahun . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
    }

    public function compare() {
        $availableYears = $this->mautModel->getAvailableYears();
        $comparisons = [];
        
        if (count($availableYears) >= 2) {
            foreach ($availableYears as $yearData) {
                $tahun = $yearData['tahun'];
                $validation = $this->mautModel->validateMautCalculation($tahun);
                
                if ($validation['is_valid']) {
                    $result = $this->mautModel->calculateMaut($tahun);
                    if ($result) {
                        $topRs = array_slice($result['final_scores'], 0, 3, true);
                        $comparisons[$tahun] = [
                            'tahun' => $tahun,
                            'top_rs' => $topRs,
                            'total_rs' => count($result['final_scores'])
                        ];
                    }
                }
            }
        }
        
        require_once __DIR__ . '/../views/maut/compare.php';
    }

    public function save() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        $validation = $this->mautModel->validateMautCalculation($tahun);
        if (!$validation['is_valid']) {
            header('Location: index.php?controller=Maut&action=index&error=Data tidak valid untuk perhitungan MAUT');
            return;
        }

        $result = $this->mautModel->calculateMaut($tahun);
        
        if (!$result) {
            header('Location: index.php?controller=Maut&action=index&error=Gagal melakukan perhitungan MAUT');
            return;
        }

        if ($this->mautModel->saveHasilMaut($tahun, $result['final_scores'])) {
            header('Location: index.php?controller=Maut&action=index&success=Hasil perhitungan MAUT berhasil disimpan');
        } else {
            header('Location: index.php?controller=Maut&action=index&error=Gagal menyimpan hasil perhitungan MAUT');
        }
    }

    public function showSaved() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        $hasilMaut = $this->mautModel->getHasilMautByTahun($tahun);
        
        if (empty($hasilMaut)) {
            header('Location: index.php?controller=Maut&action=index&error=Hasil perhitungan tidak ditemukan');
            return;
        }

        foreach ($hasilMaut as &$data) {
            if ($data['nilai_utilitas'] >= 0.67) {
                $data['priority'] = 'Tinggi';
                $data['priority_class'] = 'success';
            } elseif ($data['nilai_utilitas'] >= 0.33) {
                $data['priority'] = 'Sedang';
                $data['priority_class'] = 'warning';
            } else {
                $data['priority'] = 'Rendah';
                $data['priority_class'] = 'danger';
            }
        }

        require_once __DIR__ . '/../views/maut/saved.php';
    }

    public function deleteSaved() {
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
        
        if (!$tahun) {
            header('Location: index.php?controller=Maut&action=index&error=Tahun harus dipilih');
            return;
        }

        if ($this->mautModel->deleteHasilMaut($tahun)) {
            header('Location: index.php?controller=Maut&action=index&success=Hasil perhitungan berhasil dihapus');
        } else {
            header('Location: index.php?controller=Maut&action=index&error=Gagal menghapus hasil perhitungan');
        }
    }
}