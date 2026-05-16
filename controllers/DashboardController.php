<?php
session_start();

class DashboardController {
    private $dashboardModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }
        require_once __DIR__ . '/../models/DashboardModel.php';
        $this->dashboardModel = new DashboardModel();
    }

    public function index() {
        $stats = $this->dashboardModel->getSystemStats();
        $systemInfo = $this->dashboardModel->getSystemInfo();

        $validationData = [];
        foreach ($stats['available_years'] as $yearData) {
            $tahun = $yearData['tahun'];
            $validation = $this->dashboardModel->validateMautDataCompleteness($tahun);
            $validationData[$tahun] = $validation;
        }

        require_once __DIR__ . '/../views/dashboard/index.php';
    }

    public function admin() {
        $stats = $this->dashboardModel->getSystemStats();
        $systemInfo = $this->dashboardModel->getSystemInfo();

        $validationData = [];
        foreach ($stats['available_years'] as $yearData) {
            $tahun = $yearData['tahun'];
            $validation = $this->dashboardModel->validateMautDataCompleteness($tahun);
            $validationData[$tahun] = $validation;
        }

        require_once __DIR__ . '/../views/dashboard/admin.php';
    }

    public function operator() {
        $stats = $this->dashboardModel->getSystemStats();
        $systemInfo = $this->dashboardModel->getSystemInfo();

        $validationData = [];
        foreach ($stats['available_years'] as $yearData) {
            $tahun = $yearData['tahun'];
            $validation = $this->dashboardModel->validateMautDataCompleteness($tahun);
            $validationData[$tahun] = $validation;
        }

        require_once __DIR__ . '/../views/dashboard/operator.php';
    }

    public function exportData() {
        $format = isset($_GET['format']) ? $_GET['format'] : 'excel';
        $stats = $this->dashboardModel->getSystemStats();
        
        if ($format === 'excel') {
            $this->exportToExcel($stats);
        } else {
            $this->exportToPdf($stats);
        }
    }

    private function exportToExcel($stats) {
        require_once __DIR__ . '/../vendor/autoload.php';
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        
        $spreadsheet->getProperties()
            ->setCreator('MAUT System')
            ->setLastModifiedBy('MAUT System')
            ->setTitle('Dashboard Data Export')
            ->setSubject('System Statistics')
            ->setDescription('Export data statistik sistem');

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Statistik Sistem');
        
        $sheet->setCellValue('A1', 'STATISTIK SISTEM EVALUASI RUMAH SAKIT');
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        
        $row = 3;
        $sheet->setCellValue('A' . $row, 'Total Rumah Sakit');
        $sheet->setCellValue('B' . $row, $stats['total_rumah_sakit']);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Total Kriteria');
        $sheet->setCellValue('B' . $row, $stats['total_kriteria']);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Total Evaluasi');
        $sheet->setCellValue('B' . $row, $stats['total_evaluasi']);
        $row++;
        
        $sheet->setCellValue('A' . $row, 'Total Hasil MAUT');
        $sheet->setCellValue('B' . $row, $stats['total_hasil_maut']);
        $row += 2;
        
        if (!empty($stats['top_rumah_sakit'])) {
            $sheet->setCellValue('A' . $row, 'TOP RUMAH SAKIT');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Ranking');
            $sheet->setCellValue('B' . $row, 'Kode RS');
            $sheet->setCellValue('C' . $row, 'Nama RS');
            $sheet->setCellValue('D' . $row, 'Nilai Utilitas');
            $sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
            $row++;
            
            foreach ($stats['top_rumah_sakit'] as $rs) {
                $sheet->setCellValue('A' . $row, $rs['ranking']);
                $sheet->setCellValue('B' . $row, $rs['kode_rs']);
                $sheet->setCellValue('C' . $row, $rs['nama_rs']);
                $sheet->setCellValue('D' . $row, number_format($rs['nilai_utilitas'], 2));
                $row++;
            }
        }
        
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $filename = 'dashboard_export_' . date('Y-m-d') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
    }

    private function exportToPdf($stats) {
        require_once __DIR__ . '/../vendor/autoload.php';
        
        $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('MAUT System');
        $pdf->SetAuthor('System');
        $pdf->SetTitle('Dashboard Export');
        $pdf->SetSubject('Statistik Sistem');
        
        $pdf->SetMargins(15, 20, 15);
        $pdf->SetAutoPageBreak(TRUE, 25);
        $pdf->AddPage();
        
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'STATISTIK SISTEM EVALUASI RUMAH SAKIT', 0, 1, 'C');
        $pdf->Ln(5);
        
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(60, 8, 'Total Rumah Sakit:', 0, 0, 'L');
        $pdf->Cell(40, 8, $stats['total_rumah_sakit'], 0, 1, 'L');
        
        $pdf->Cell(60, 8, 'Total Kriteria:', 0, 0, 'L');
        $pdf->Cell(40, 8, $stats['total_kriteria'], 0, 1, 'L');
        
        $pdf->Cell(60, 8, 'Total Evaluasi:', 0, 0, 'L');
        $pdf->Cell(40, 8, $stats['total_evaluasi'], 0, 1, 'L');
        
        $pdf->Cell(60, 8, 'Total Hasil MAUT:', 0, 0, 'L');
        $pdf->Cell(40, 8, $stats['total_hasil_maut'], 0, 1, 'L');
        
        $filename = 'dashboard_export_' . date('Y-m-d') . '.pdf';
        $pdf->Output($filename, 'D');
    }

}