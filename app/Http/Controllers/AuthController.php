<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\AuthDataTable;
use App\Http\Controllers\Controller;
use App\Models\Medium;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function viewAuth(Request $request, AuthDataTable $dataTable)
    {
        $mediums = Medium::all();
        return $dataTable->render('admin.templates.auth.status-table', compact('mediums'));
    }

    public function activeNews(AuthDataTable $dataTable)
    {
      
        $dataTable->status = 'active'; 
        return $dataTable->render('admin.templates.auth.active');
    }

    public function pendingNews(AuthDataTable $dataTable)
    {
        $dataTable->status = 'pending'; 
        return $dataTable->render('admin.templates.auth.pending');
    }

    public function draftNews(AuthDataTable $dataTable)
    {
     
        $dataTable->status = 'draft'; 
        return $dataTable->render('admin.templates.auth.draft');
    }
}