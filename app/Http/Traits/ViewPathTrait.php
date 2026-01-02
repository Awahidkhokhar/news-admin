<?php

namespace App\Http\Traits;
use Illuminate\Database\Eloquent\Factories\HasFactory;


trait ViewPathTrait
{
    public function loadAdminView(string $path, array $data = [])
    {
        return view("admin.templates.".$path, $data);
    }
}