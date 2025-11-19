<?php

namespace App\Services;

use App\Models\DataSiswa;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportSiswaService
{
    public function exportToExcel($filters = [])
    {
        $fileName = 'data_siswa_' . date('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new \App\Exports\DataSiswaExport($filters), $fileName);
    }

    public function exportToPdf($filters = [])
    {
        $dataSiswa = $this->getFilteredData($filters);

        $pdf = Pdf::loadView('export.siswa-pdf', ['siswas' => $dataSiswa]);
        $fileName = 'data_siswa_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($fileName);
    }

    public function exportToWord($filters = [])
    {
        $dataSiswa = $this->getFilteredData($filters);

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // Title
        $section->addText('DATA SISWA', [
            'name' => 'Arial',
            'size' => 16,
            'bold' => true
        ], [
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);
        
        $section->addTextBreak(1);

        // Create table
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // Header
        $table->addRow();
        $table->addCell(null, ['bgColor' => 'E2E8F0'])->addText('No', ['bold' => true]);
        $table->addCell(null, ['bgColor' => 'E2E8F0'])->addText('Nama Lengkap', ['bold' => true]);
        $table->addCell(null, ['bgColor' => 'E2E8F0'])->addText('NISN', ['bold' => true]);
        $table->addCell(null, ['bgColor' => 'E2E8F0'])->addText('Tempat Lahir', ['bold' => true]);
        $table->addCell(null, ['bgColor' => 'E2E8F0'])->addText('Tanggal Lahir', ['bold' => true]);
        $table->addCell(null, ['bgColor' => 'E2E8F0'])->addText('Jenis Kelamin', ['bold' => true]);
        $table->addCell(null, ['bgColor' => 'E2E8F0'])->addText('Jurusan', ['bold' => true]);

        // Data
        foreach ($dataSiswa as $index => $siswa) {
            $table->addRow();
            $table->addCell()->addText(($index + 1));
            $table->addCell()->addText($siswa->nama_lengkap);
            $table->addCell()->addText($siswa->nisn);
            $table->addCell()->addText($siswa->tempat_lahir);
            $table->addCell()->addText($siswa->tanggal_lahir);
            $table->addCell()->addText($siswa->jenis_kelamin);
            $table->addCell()->addText($siswa->jurusan);
        }

        $fileName = 'data_siswa_' . date('Y-m-d_H-i-s') . '.docx';
        $tempFile = tempnam(sys_get_temp_dir(), 'word_export_');
        
        $xmlWriter = WordIOFactory::createWriter($phpWord, 'Word2007');
        $xmlWriter->save($tempFile);
        
        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    private function getFilteredData($filters = [])
    {
        $query = DataSiswa::query();

        if (!empty($filters['jurusan'])) {
            $query->where('jurusan', $filters['jurusan']);
        }

        if (!empty($filters['jenis_kelamin'])) {
            $query->where('jenis_kelamin', $filters['jenis_kelamin']);
        }

        if (!empty($filters['tanggal_lahir'])) {
            $query->where('tanggal_lahir', $filters['tanggal_lahir']);
        }

        return $query->get();
    }
}