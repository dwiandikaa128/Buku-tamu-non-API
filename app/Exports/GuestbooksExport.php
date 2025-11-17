<?php

namespace App\Exports;

use App\Models\Guestbook;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping; // <-- WAJIB TAMBAH

class GuestbooksExport implements FromCollection, WithHeadings, WithMapping // <-- TAMBAH WithMapping
{
    private $rowNumber = 0; // <-- Variabel untuk menghitung nomor urut

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Ambil semua data buku tamu dari database
        return Guestbook::select('tanggal', 'nama', 'no_tlp', 'asal_instansi', 'keperluan')->get();
    }

    /**
     * Define the headings for the Excel file.
     * @return array
     */
    public function headings(): array
    {
        // Tambahkan 'No' sebagai header pertama
        return [
            'No', // <-- HEADER BARU
            'tanggal',
            'nama',
            'no_HP',
            'asal_instansi',
            'keperluan',
        ];
    }

    /**
     * Mapping data untuk menambahkan nomor urut.
     * @param mixed $guestbook
     * @return array
     */
    public function map($guestbook): array
    {
        $this->rowNumber++; // Naikkan nomor urut
        
        // Kembalikan data dalam bentuk array dengan nomor urut di awal
        return [
            $this->rowNumber, // Kolom Nomor Urut
            $guestbook->tanggal,
            $guestbook->nama,
            $guestbook->no_tlp,
            $guestbook->asal_instansi,
            $guestbook->keperluan,
        ];
    }
}