<?php

namespace App\DataTables;

use App\Models\News;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Services\DataTable;

class ReporterDataTable extends DataTable
{
    public $status; // ✅ for filtering by active/pending/draft

    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('status', function ($news) {
                $badgeClass = match ($news->status) {
                    'active' => 'success',
                    'pending' => 'warning',
                    'draft' => 'secondary',
                    default => 'dark',
                };
                return '<span class="badge bg-' . $badgeClass . '">' . ucfirst($news->status) . '</span>';
            })
            ->addColumn('action', function ($news) {
                return '
                    <div class="btn-group" style="gap:4px;">
                        <a href="' . route('reporter.news.edit', $news->id) . '" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </div>
                ';
            })
            ->rawColumns(['status', 'action']);
    }

    public function query(News $model)
    {
        $query = $model->newQuery()->select(['id', 'title', 'status', 'medium_id']);

        // ✅ Filter by status
        if (!empty($this->status)) {
            $query->where('status', $this->status);
        }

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
            ['data' => 'id', 'title' => 'ID'],
            ['data' => 'title', 'title' => 'Title'],
            ['data' => 'status', 'title' => 'Status'],
            ['data' => 'action', 'title' => 'Action', 'orderable' => false, 'searchable' => false],
        ];
    }

    protected function filename(): string
    {
        return 'News_' . date('YmdHis');
    }
}