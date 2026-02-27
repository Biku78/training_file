<?php

namespace App\Interfaces;

interface TittleInterface {
    public function store(array $data);
    public function getAll();
    public function generateUniqueId();
}