<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\ReporterDataTable; // or NewsDataTable if you use that
use App\DataTables\NewsDataTable;
use App\Models\Medium;

class ViewNewsController extends Controller
{
    /**
     * Show all news (default list)
     */
    // public function index(ReporterDataTable $dataTable)
    // {
    //       $mediums = Medium::all(); 
    //     $dataTable->status = 'active';
    //     return $dataTable->render('admin.templates.reporter.active', compact('mediums'));
    // }

    /**
     * Show only Active News
     */
    public function active(ReporterDataTable $dataTable)
    {
         $mediums = Medium::all(); 
        $dataTable->status = 'active';

        return $dataTable->render('admin.templates.reporter.active', compact('mediums'));
    }

    /**
     * Show only Pending News
     */
    public function pending(ReporterDataTable $dataTable)

    {
         $mediums = Medium::all(); 
        $dataTable->status = 'pending';
        return $dataTable->render('admin.templates.reporter.pending', compact('mediums'));
    }

    /**
     * Show only Draft News
     */
    public function draft(ReporterDataTable $dataTable)
    {
         $mediums = Medium::all(); 
        $dataTable->status = 'draft';
        return $dataTable->render('admin.templates.reporter.draft',compact('mediums'));
    }
}