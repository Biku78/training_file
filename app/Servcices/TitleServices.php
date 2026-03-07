<?php

namespace App\Servcices;

use App\Interfaces\TittleInterface;

class TitleServices implements TittleInterface
{
    public function getAll(): array
    {
        return session('forms', []);
    }
    
    public function generateUniqueId(): string
    {
        $records    = session('forms', []);
        $lastNumber = count($records);
        $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        $bik = env('BIKRAM');
        return $bik . $nextNumber;
    }

    public function store(array $data): void
    {
        // dd($data);
        $records   = session('forms', []);
        // dd($records );
        $records[] = $data;
        session(['forms' => $records]);
    }

}