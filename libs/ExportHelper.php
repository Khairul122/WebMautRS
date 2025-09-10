<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use TCPDF;

class ExportHelper {
    
    public static function exportRankingToPDF($hasilMaut, $tahun) {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('Sistem MAUT RS');
        $pdf->SetAuthor('Sistem MAUT');
        $pdf->SetTitle('Ranking Rumah Sakit - Tahun ' . $tahun);
        $pdf->SetSubject('Hasil Ranking MAUT');
        
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(15, 27, 15);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);
        $pdf->SetAutoPageBreak(TRUE, 25);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        
        $pdf->AddPage();
        
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'RANKING RUMAH SAKIT', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 6, 'Metode MAUT (Multi-Attribute Utility Theory)', 0, 1, 'C');
        $pdf->Cell(0, 6, 'Tahun Evaluasi: ' . $tahun, 0, 1, 'C');
        $pdf->Cell(0, 6, 'Tanggal Export: ' . date('d/m/Y H:i'), 0, 1, 'C');
        $pdf->Ln(10);
        
        $priorityCounts = ['Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0];
        foreach ($hasilMaut as $data) {
            if ($data['nilai_utilitas'] >= 0.67) {
                $priorityCounts['Tinggi']++;
            } elseif ($data['nilai_utilitas'] >= 0.33) {
                $priorityCounts['Sedang']++;
            } else {
                $priorityCounts['Rendah']++;
            }
        }
        
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'RINGKASAN HASIL', 0, 1, 'L');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(50, 6, 'Total Rumah Sakit:', 0, 0, 'L');
        $pdf->Cell(40, 6, count($hasilMaut) . ' RS', 0, 1, 'L');
        $pdf->Cell(50, 6, 'Prioritas Tinggi (≥0.67):', 0, 0, 'L');
        $pdf->Cell(40, 6, $priorityCounts['Tinggi'] . ' RS', 0, 1, 'L');
        $pdf->Cell(50, 6, 'Prioritas Sedang (0.33-0.66):', 0, 0, 'L');
        $pdf->Cell(40, 6, $priorityCounts['Sedang'] . ' RS', 0, 1, 'L');
        $pdf->Cell(50, 6, 'Prioritas Rendah (<0.33):', 0, 0, 'L');
        $pdf->Cell(40, 6, $priorityCounts['Rendah'] . ' RS', 0, 1, 'L');
        $pdf->Ln(8);
        
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'RANKING RUMAH SAKIT', 0, 1, 'L');
        
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(230, 230, 230);
        $pdf->Cell(15, 8, 'Rank', 1, 0, 'C', 1);
        $pdf->Cell(25, 8, 'Kode RS', 1, 0, 'C', 1);
        $pdf->Cell(80, 8, 'Nama Rumah Sakit', 1, 0, 'C', 1);
        $pdf->Cell(25, 8, 'Skor MAUT', 1, 0, 'C', 1);
        $pdf->Cell(25, 8, 'Prioritas', 1, 1, 'C', 1);
        
        $pdf->SetFont('helvetica', '', 8);
        foreach ($hasilMaut as $data) {
            $priority = '';
            if ($data['nilai_utilitas'] >= 0.67) {
                $priority = 'Tinggi';
            } elseif ($data['nilai_utilitas'] >= 0.33) {
                $priority = 'Sedang';
            } else {
                $priority = 'Rendah';
            }
            
            $pdf->Cell(15, 6, $data['ranking'], 1, 0, 'C');
            $pdf->Cell(25, 6, $data['kode_rs'], 1, 0, 'C');
            $pdf->Cell(80, 6, substr($data['nama_rs'], 0, 45), 1, 0, 'L');
            $pdf->Cell(25, 6, number_format($data['nilai_utilitas'], 4), 1, 0, 'C');
            $pdf->Cell(25, 6, $priority, 1, 1, 'C');
        }
        
        $pdf->Ln(10);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(0, 4, 'Keterangan:', 0, 1, 'L');
        $pdf->Cell(0, 4, '• Prioritas Tinggi: Nilai utilitas 0.67 - 1.0', 0, 1, 'L');
        $pdf->Cell(0, 4, '• Prioritas Sedang: Nilai utilitas 0.33 - 0.66', 0, 1, 'L');
        $pdf->Cell(0, 4, '• Prioritas Rendah: Nilai utilitas 0.0 - 0.32', 0, 1, 'L');
        $pdf->Cell(0, 4, '• Metode: MAUT (Multi-Attribute Utility Theory)', 0, 1, 'L');
        
        return $pdf->Output('Ranking_MAUT_' . $tahun . '.pdf', 'D');
    }
    
    public static function exportMautCalculationToExcel($result) {
        $spreadsheet = new Spreadsheet();
        
        self::createRankingSheet($spreadsheet, $result);
        self::createOriginalDataSheet($spreadsheet, $result);
        self::createNormalizedSheet($spreadsheet, $result);
        self::createWeightedSheet($spreadsheet, $result);
        self::createSummarySheet($spreadsheet, $result);
        
        $writer = new Xlsx($spreadsheet);
        
        $filename = 'MAUT_Calculation_' . $result['tahun'] . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
    }
    
    private static function createRankingSheet($spreadsheet, $result) {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking');
        
        $sheet->setCellValue('A1', 'RANKING RUMAH SAKIT - TAHUN ' . $result['tahun']);
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('A3', 'Rank');
        $sheet->setCellValue('B3', 'Kode RS');
        $sheet->setCellValue('C3', 'Nama Rumah Sakit');
        $sheet->setCellValue('D3', 'Skor MAUT');
        $sheet->setCellValue('E3', 'Prioritas');
        $sheet->setCellValue('F3', 'Persentase');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:F3')->applyFromArray($headerStyle);
        
        $row = 4;
        foreach ($result['final_scores'] as $rsId => $data) {
            $priority = '';
            if ($data['score'] >= 0.67) {
                $priority = 'Tinggi';
            } elseif ($data['score'] >= 0.33) {
                $priority = 'Sedang';
            } else {
                $priority = 'Rendah';
            }
            
            $sheet->setCellValue('A' . $row, $data['rank']);
            $sheet->setCellValue('B' . $row, $data['rs_info']['kode_rs']);
            $sheet->setCellValue('C' . $row, $data['rs_info']['nama_rs']);
            $sheet->setCellValue('D' . $row, $data['score']);
            $sheet->setCellValue('E' . $row, $priority);
            $sheet->setCellValue('F' . $row, $data['score'] * 100 . '%');
            
            $sheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }
        
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(12);
        $sheet->getColumnDimension('C')->setWidth(35);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(12);
        $sheet->getColumnDimension('F')->setWidth(12);
    }
    
    private static function createOriginalDataSheet($spreadsheet, $result) {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Data Asli');
        
        $sheet->setCellValue('A1', 'MATRIKS DATA ASLI - TAHUN ' . $result['tahun']);
        $sheet->mergeCells('A1:' . chr(65 + count($result['kriteria'])) . '1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('A3', 'Rumah Sakit');
        $col = 1;
        foreach ($result['kriteria'] as $kriteria) {
            $sheet->setCellValue(chr(65 + $col) . '3', $kriteria['kode_kriteria']);
            $sheet->setCellValue(chr(65 + $col) . '4', '(' . ucfirst($kriteria['jenis']) . ')');
            $sheet->setCellValue(chr(65 + $col) . '5', 'Bobot: ' . $kriteria['bobot']);
            $col++;
        }
        
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:' . chr(65 + count($result['kriteria'])) . '5')->applyFromArray($headerStyle);
        
        $row = 6;
        foreach ($result['final_scores'] as $rsId => $data) {
            $sheet->setCellValue('A' . $row, $data['rs_info']['nama_rs']);
            $col = 1;
            foreach ($result['kriteria'] as $kriteria) {
                $value = isset($data['original'][$kriteria['id']]) ? $data['original'][$kriteria['id']] : 0;
                $sheet->setCellValue(chr(65 + $col) . $row, $value);
                $col++;
            }
            $sheet->getStyle('A' . $row . ':' . chr(65 + count($result['kriteria'])) . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }
        
        $row += 2;
        $sheet->setCellValue('A' . $row, 'Min Value');
        $col = 1;
        foreach ($result['kriteria'] as $kriteria) {
            $minValue = $result['min_max_values'][$kriteria['id']]['min'];
            $sheet->setCellValue(chr(65 + $col) . $row, $minValue);
            $col++;
        }
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Max Value');
        $col = 1;
        foreach ($result['kriteria'] as $kriteria) {
            $maxValue = $result['min_max_values'][$kriteria['id']]['max'];
            $sheet->setCellValue(chr(65 + $col) . $row, $maxValue);
            $col++;
        }
        
        $sheet->getColumnDimension('A')->setWidth(30);
        for ($i = 1; $i <= count($result['kriteria']); $i++) {
            $sheet->getColumnDimension(chr(65 + $i))->setWidth(15);
        }
    }
    
    private static function createNormalizedSheet($spreadsheet, $result) {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Normalisasi');
        
        $sheet->setCellValue('A1', 'MATRIKS NORMALISASI - TAHUN ' . $result['tahun']);
        $sheet->mergeCells('A1:' . chr(65 + count($result['kriteria'])) . '1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('A3', 'Rumah Sakit');
        $col = 1;
        foreach ($result['kriteria'] as $kriteria) {
            $sheet->setCellValue(chr(65 + $col) . '3', $kriteria['kode_kriteria']);
            $sheet->setCellValue(chr(65 + $col) . '4', 'Normalisasi');
            $col++;
        }
        
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:' . chr(65 + count($result['kriteria'])) . '4')->applyFromArray($headerStyle);
        
        $row = 5;
        foreach ($result['final_scores'] as $rsId => $data) {
            $sheet->setCellValue('A' . $row, $data['rs_info']['nama_rs']);
            $col = 1;
            foreach ($result['kriteria'] as $kriteria) {
                $value = isset($data['normalized'][$kriteria['id']]) ? $data['normalized'][$kriteria['id']] : 0;
                $sheet->setCellValue(chr(65 + $col) . $row, $value);
                $col++;
            }
            $sheet->getStyle('A' . $row . ':' . chr(65 + count($result['kriteria'])) . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }
        
        $sheet->getColumnDimension('A')->setWidth(30);
        for ($i = 1; $i <= count($result['kriteria']); $i++) {
            $sheet->getColumnDimension(chr(65 + $i))->setWidth(15);
        }
    }
    
    private static function createWeightedSheet($spreadsheet, $result) {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Pembobotan');
        
        $sheet->setCellValue('A1', 'MATRIKS PEMBOBOTAN - TAHUN ' . $result['tahun']);
        $sheet->mergeCells('A1:' . chr(66 + count($result['kriteria'])) . '1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('A3', 'Rumah Sakit');
        $col = 1;
        foreach ($result['kriteria'] as $kriteria) {
            $sheet->setCellValue(chr(65 + $col) . '3', $kriteria['kode_kriteria']);
            $sheet->setCellValue(chr(65 + $col) . '4', '× ' . $kriteria['bobot']);
            $col++;
        }
        $sheet->setCellValue(chr(65 + $col) . '3', 'Skor Akhir');
        $sheet->setCellValue(chr(65 + $col) . '4', 'Σ Bobot');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:' . chr(66 + count($result['kriteria'])) . '4')->applyFromArray($headerStyle);
        
        $row = 5;
        foreach ($result['final_scores'] as $rsId => $data) {
            $sheet->setCellValue('A' . $row, $data['rs_info']['nama_rs']);
            $col = 1;
            foreach ($result['kriteria'] as $kriteria) {
                $value = isset($data['weighted'][$kriteria['id']]) ? $data['weighted'][$kriteria['id']] : 0;
                $sheet->setCellValue(chr(65 + $col) . $row, $value);
                $col++;
            }
            $sheet->setCellValue(chr(65 + $col) . $row, $data['score']);
            $sheet->getStyle('A' . $row . ':' . chr(66 + count($result['kriteria'])) . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }
        
        $sheet->getColumnDimension('A')->setWidth(30);
        for ($i = 1; $i <= count($result['kriteria']) + 1; $i++) {
            $sheet->getColumnDimension(chr(65 + $i))->setWidth(15);
        }
    }
    
    private static function createSummarySheet($spreadsheet, $result) {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Ringkasan');
        
        $sheet->setCellValue('A1', 'RINGKASAN PERHITUNGAN MAUT');
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('A3', 'Tahun Evaluasi:');
        $sheet->setCellValue('B3', $result['tahun']);
        $sheet->setCellValue('A4', 'Tanggal Export:');
        $sheet->setCellValue('B4', date('d/m/Y H:i'));
        $sheet->setCellValue('A5', 'Total Rumah Sakit:');
        $sheet->setCellValue('B5', count($result['final_scores']));
        $sheet->setCellValue('A6', 'Total Kriteria:');
        $sheet->setCellValue('B6', count($result['kriteria']));
        
        $scores = array_column($result['final_scores'], 'score');
        $sheet->setCellValue('A8', 'Skor Tertinggi:');
        $sheet->setCellValue('B8', max($scores));
        $sheet->setCellValue('A9', 'Skor Terendah:');
        $sheet->setCellValue('B9', min($scores));
        $sheet->setCellValue('A10', 'Rata-rata Skor:');
        $sheet->setCellValue('B10', array_sum($scores) / count($scores));
        
        $priorityCounts = ['Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0];
        foreach ($result['final_scores'] as $data) {
            if ($data['score'] >= 0.67) {
                $priorityCounts['Tinggi']++;
            } elseif ($data['score'] >= 0.33) {
                $priorityCounts['Sedang']++;
            } else {
                $priorityCounts['Rendah']++;
            }
        }
        
        $sheet->setCellValue('A12', 'Distribusi Prioritas:');
        $sheet->setCellValue('A13', 'Tinggi (≥0.67):');
        $sheet->setCellValue('B13', $priorityCounts['Tinggi'] . ' RS');
        $sheet->setCellValue('A14', 'Sedang (0.33-0.66):');
        $sheet->setCellValue('B14', $priorityCounts['Sedang'] . ' RS');
        $sheet->setCellValue('A15', 'Rendah (<0.33):');
        $sheet->setCellValue('B15', $priorityCounts['Rendah'] . ' RS');
        
        $sheet->getStyle('A3:A15')->getFont()->setBold(true);
        $sheet->getColumnDimension('A')->setWidth(25);
        $sheet->getColumnDimension('B')->setWidth(20);
    }
    
    public static function exportRankingToExcel($hasilMaut, $tahun) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ranking');
        
        $sheet->setCellValue('A1', 'RANKING RUMAH SAKIT - TAHUN ' . $tahun);
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('A3', 'Rank');
        $sheet->setCellValue('B3', 'Kode RS');
        $sheet->setCellValue('C3', 'Nama Rumah Sakit');
        $sheet->setCellValue('D3', 'Nilai Utilitas');
        $sheet->setCellValue('E3', 'Prioritas');
        $sheet->setCellValue('F3', 'Tanggal Hitung');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:F3')->applyFromArray($headerStyle);
        
        $row = 4;
        foreach ($hasilMaut as $data) {
            $priority = '';
            if ($data['nilai_utilitas'] >= 0.67) {
                $priority = 'Tinggi';
            } elseif ($data['nilai_utilitas'] >= 0.33) {
                $priority = 'Sedang';
            } else {
                $priority = 'Rendah';
            }
            
            $sheet->setCellValue('A' . $row, $data['ranking']);
            $sheet->setCellValue('B' . $row, $data['kode_rs']);
            $sheet->setCellValue('C' . $row, $data['nama_rs']);
            $sheet->setCellValue('D' . $row, $data['nilai_utilitas']);
            $sheet->setCellValue('E' . $row, $priority);
            $sheet->setCellValue('F' . $row, $data['tanggal_hitung']);
            
            $sheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }
        
        $priorityCounts = ['Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0];
        foreach ($hasilMaut as $data) {
            if ($data['nilai_utilitas'] >= 0.67) {
                $priorityCounts['Tinggi']++;
            } elseif ($data['nilai_utilitas'] >= 0.33) {
                $priorityCounts['Sedang']++;
            } else {
                $priorityCounts['Rendah']++;
            }
        }
        
        $row += 2;
        $sheet->setCellValue('A' . $row, 'RINGKASAN:');
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $row++;
        $sheet->setCellValue('A' . $row, 'Total RS: ' . count($hasilMaut));
        $row++;
        $sheet->setCellValue('A' . $row, 'Prioritas Tinggi: ' . $priorityCounts['Tinggi'] . ' RS');
        $row++;
        $sheet->setCellValue('A' . $row, 'Prioritas Sedang: ' . $priorityCounts['Sedang'] . ' RS');
        $row++;
        $sheet->setCellValue('A' . $row, 'Prioritas Rendah: ' . $priorityCounts['Rendah'] . ' RS');
        
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(12);
        $sheet->getColumnDimension('C')->setWidth(35);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(12);
        $sheet->getColumnDimension('F')->setWidth(15);
        
        $writer = new Xlsx($spreadsheet);
        
        $filename = 'Ranking_MAUT_' . $tahun . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
    }
}