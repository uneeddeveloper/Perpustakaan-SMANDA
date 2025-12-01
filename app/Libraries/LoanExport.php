<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LoanExport
{
    public function exportToExcel(array $loans): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', '#');
        $sheet->setCellValue('B1', 'Nama Peminjam');
        $sheet->setCellValue('C1', 'Judul Buku');
        $sheet->setCellValue('D1', 'Jumlah');
        $sheet->setCellValue('E1', 'Tgl Pinjam');
        $sheet->setCellValue('F1', 'Tenggat');
        $sheet->setCellValue('G1', 'Tgl Pengembalian');
        $sheet->setCellValue('H1', 'Status');

        // Data
        $row = 2;
        foreach ($loans as $i => $loan) {
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", "{$loan['first_name']} {$loan['last_name']}");
            $sheet->setCellValue("C{$row}", "{$loan['title']} ({$loan['year']})");
            $sheet->setCellValue("D{$row}", $loan['quantity']);
            $sheet->setCellValue("E{$row}", $loan['loan_date']);
            $sheet->setCellValue("F{$row}", $loan['due_date']);
            $sheet->setCellValue("G{$row}", $loan['return_date']);

            $isFined = $loan['fine_id'] != null;
            $isFinePaid = $isFined ? (($loan['amount_paid'] ?? 0) >= $loan['fine_amount']) : true;
            $status = $isFinePaid ? ($isFined ? 'Lunas' : 'Selesai') : 'Menunggak';
            $sheet->setCellValue("H{$row}", $status);

            $row++;
        }

        // Output
        $filename = 'data_pengembalian_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
