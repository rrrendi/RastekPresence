<?php

namespace App\Exports;

use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Tambahkan library ini
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// Tambahkan "ShouldAutoSize" pada implements
class RekapPresensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $presensis;
    
    public function __construct($presensis)
    {
        $this->presensis = $presensis;
    }
    
    public function collection()
    {
        return $this->presensis;
    }
    
    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Tanggal',
            'Waktu Masuk',
            'Waktu Keluar',
            'Durasi Kerja',
            'Status',
            'Keterangan',
        ];
    }
    
    public function map($presensi): array
    {
        static $no = 0;
        $no++;
        
        return [
            $no,
            $presensi->user->nama,
            $presensi->tanggal->format('d-m-Y'),
            $presensi->waktu_masuk ? $presensi->waktu_masuk->format('H:i') : '-',
            $presensi->waktu_keluar ? $presensi->waktu_keluar->format('H:i') : '-',
            $presensi->getDurasiKerja(),
            ucfirst($presensi->status),
            $presensi->catatan ?? '-',
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            // Baris pertama (Headings) dibuat tebal (bold)
            1 => ['font' => ['bold' => true]],
        ];
    }
}