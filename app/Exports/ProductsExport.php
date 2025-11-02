<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class ProductsExport implements FromCollection, WithHeadings, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Product::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Unit',
            'Category',
            'Description',
            'Stock',
            'Supplier',
            'Created At',
            'Updated At',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Ambil tanggal input pertama & terakhir dari database
                $firstDate = Product::orderBy('created_at', 'asc')->value('created_at');
                $lastDate  = Product::orderBy('created_at', 'desc')->value('created_at');

                // Format tanggal jadi dd/mm/YYYY
                $periode = 'Periode: ';
                if ($firstDate && $lastDate) {
                    $periode .= date('d/m/Y', strtotime($firstDate)) . ' s/d ' . date('d/m/Y', strtotime($lastDate));
                } else {
                    $periode .= '-';
                }

                // Tambahkan baris kosong untuk header
                $sheet->insertNewRowBefore(1, 5);

                // Tambah logo
                $drawing = new Drawing();
                $drawing->setName('Logo');
                $drawing->setDescription('Company Logo');
                $drawing->setPath(public_path('nailongg.png')); // logo di folder public
                $drawing->setHeight(60);
                $drawing->setCoordinates('A1');
                $drawing->setWorksheet($sheet);

                // Header teks
                $sheet->setCellValue('C1', 'Loong Jaya Nusantara');
                $sheet->setCellValue('C2', 'Rekap Mutasi Data Barang');
                $sheet->setCellValue('C3', $periode);

                // Merge dan style header
                $sheet->mergeCells('C1:I1');
                $sheet->mergeCells('C2:I2');
                $sheet->mergeCells('C3:I3');

                $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('C2')->getFont()->setBold(true)->setSize(13)->getColor()->setARGB('FF0000');
                $sheet->getStyle('C3')->getFont()->setSize(11);
                $sheet->getStyle('C1:C3')->getAlignment()->setHorizontal('center');

                // Tambahkan footer di bawah data
                $highestRow = $sheet->getHighestRow() + 3;

                $sheet->setCellValue('A' . $highestRow, '*) Termasuk di dalamnya adalah data barang beserta satuan, kategori, deskripsi, jumlah stok, dan informasi pemasok.');

                $sheet->mergeCells("A{$highestRow}:I{$highestRow}");
                $sheet->getStyle("A{$highestRow}")->getFont()->setItalic(true)->setSize(10);

                // Bagian tanda tangan
                $footerStart = $highestRow + 3;
                $sheet->setCellValue("A{$footerStart}", 'Dilaksanakan Oleh,');
                $sheet->setCellValue("D{$footerStart}", 'Diketahui Oleh,');

                $sheet->getStyle("A{$footerStart}:D{$footerStart}")->getFont()->setBold(true);
                $sheet->getStyle("A{$footerStart}:D{$footerStart}")->getAlignment()->setHorizontal('center');

                // Garis tanda tangan
                $line1 = $footerStart + 4;
                $sheet->setCellValue("A{$line1}", '____________________');
                $sheet->setCellValue("D{$line1}", '____________________');
                $sheet->setCellValue("G{$line1}", '____________________');

                $ttd = new Drawing();
                $ttd->setName('TTD Logistik');
                $ttd->setDescription('Tanda tangan Logistik');
                $ttd->setPath(public_path('ttd.jpeg'));
                $ttd->setHeight(50);
                $ttd->setCoordinates('A' . ($footerStart + 1));
                $ttd->setWorksheet($sheet);

                // Jabatan bawah tanda tangan
                $sheet->setCellValue("A" . ($line1 + 1), 'Logistik');
                $sheet->setCellValue("D" . ($line1 + 1), 'Kepala Depo');
                $sheet->setCellValue("G" . ($line1 + 1), 'Fin & ACC');

                $sheet->getStyle("A" . ($line1 + 1) . ":G" . ($line1 + 1))
                    ->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
