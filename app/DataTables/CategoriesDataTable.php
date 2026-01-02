<?php

namespace App\DataTables;

use App\Models\Category;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class CategoriesDataTable extends DataTable
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
           ->addColumn('action', function ($category) {
            return '
                <div class="btn-group" role="group">
                    <a href="' . route('admin.categories.edit', $category->id) . '" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="' . route('admin.categories.delete', $category->id) . '" method="POST" style="display:inline;">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                onclick="return confirm(\'Are you sure you want to delete this category?\')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            ';
        })
        ->rawColumns(['action']); // allow HTML in action column
}
    public function query(Category $model)
    {
        return $model->newQuery();
    }

    public function html()
    {
        return $this->builder()
                    ->setTableId('categories-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        Button::make('reset'),
                        Button::make('reload')
                    ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('english_title')->title('English Title'),
            Column::make('urdu_title')->title('Urdu Title'),
            Column::make('sindhi_title')->title('Sindhi Title'),
           
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(120)
                  ->addClass('text-center')
        ];
    }

    protected function filename(): string
    {
        return 'Categories_' . date('YmdHis');
    }
}