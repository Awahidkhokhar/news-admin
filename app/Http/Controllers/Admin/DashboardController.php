<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Medium;
use App\DataTables\AdminNewsDataTable;
class DashboardController extends Controller
{
    public function index()
    {
     
        $mediums = Medium::all();
        $allNews = News::all();

        $pendingCounts = [];

        foreach ($mediums as $medium) {
            $count = 0;

            
            foreach ($allNews as $news) {
                if ($news->medium_id == $medium->id && $news->status == 'pending') {
                    $count++;
                }
            }

            $pendingCounts[$medium->code] = $count;
        }

        return $this->loadAdminView('dashboard.index', compact('pendingCounts'));
    }
  

  public function showNewsByStatus(AdminNewsDataTable $dataTable, $code, $status = 'pending')
    {
        // Pass status to DataTable
        $dataTable->status = $status;

        request()->merge(['lang' => $code]);

        return $dataTable->render('admin.templates.dashboard.showNewsByStatus', [
            'mediumCode' => $code,
            'status' => $status,
        ]);
    }
}


    