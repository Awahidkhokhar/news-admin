<?php

namespace App\DataTables;

use App\Models\News;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Services\DataTable;

class NewsDataTable extends DataTable
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
          
            // ✅ Display image thumbnail
            ->addColumn('thumb', function ($news) {
                if ($news->featured_image) {
                    // Use Laravel asset helper to load from storage
                    $url = asset('storage/' . $news->featured_image);
                    return '<img src="' . $url . '" alt="Thumb" width="80" height="60" class="rounded shadow-sm">';
                } else {
                    // Show a placeholder if no image exists
                    return '<img src="https://via.placeholder.com/80x54" alt="No Image" class="rounded shadow-sm">';
                }
            })
            

            // ✅ Action buttons
            ->addColumn('action', function ($news) {
                return '
                    <div class="btn-group" role="group">
                        <a href="' . route('news.edit', $news->id) . '" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="' . route('news.delete', $news->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                    onclick="return confirm(\'Are you sure you want to delete this news?\')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                ';
            })
            ->rawColumns(['thumb', 'action']);
    }

  public function query(News $model)
{
    $query = $model->newQuery()
        ->select(['id', 'featured_image', 'title', 'medium_id']);

    // ✅ Filter by selected language (from AJAX)
    if (request()->has('lang') && request('lang') !== '') {
        $langCode = request('lang');
        $query->whereHas('medium', function ($q) use ($langCode) {
            $q->where('code', $langCode);
        });
    }

    return $query;
}


    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('news-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters([
                'responsive' => true,
                'autoWidth' => false,
                'pageLength' => 10,
                'language' => ['emptyTable' => 'No news articles found.'],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'thumb', 'title' => 'Image', 'orderable' => false, 'searchable' => false],
            ['data' => 'title', 'title' => 'Title'],
            // ['data' => 'meta_title', 'title' => 'Meta Title'],
            // ['data' => 'meta_keywords', 'title' => 'Meta Keywords'],
            // ['data' => 'meta_description', 'title' => 'Meta Description'],
            
            ['data' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false, 'class' => 'text-end'],
        ];
    }

    protected function filename(): string
    {
        return 'News_' . date('YmdHis');
    }
}