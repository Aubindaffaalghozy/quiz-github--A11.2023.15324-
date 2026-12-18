<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DokterExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return User::where('role', 'dokter')->with('poli')->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Dokter', 'Poli', 'Email', 'No. KTP', 'No. HP', 'Alamat'];
    }

    public function map($dokter): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $dokter->nama,
            optional($dokter->poli)->nama_poli ?? '-',
            $dokter->email,
            $dokter->no_ktp,
            $dokter->no_hp,
            $dokter->alamat,
        ];
    }
}