<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('action', function ($user) {
                return '
        <div class="btn-group" role="group">
            <a href="' . route('users.edit', $user->id) . '" class="btn btn-outline-success btn-sm">
                <i class="bi bi-pencil"></i>
            </a>
            <form action="' . route('users.delete', $user->id) . '" method="POST" style="display:inline;">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-outline-danger btn-sm" 
                        onclick="return confirm(\'Are you sure you want to delete this user?\')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    ';
            })


            ->rawColumns(['action']);
    }

    public function query(User $model)
    {
        return $model->newQuery()->select('id', 'name', 'email', 'created_at');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('users-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0)
            ->addAction(['title' => 'Actions']);
    }

    protected function getColumns()
    {
        return [
            ['data' => 'id', 'title' => '#'],
            ['data' => 'name', 'title' => 'Name'],
            ['data' => 'email', 'title' => 'Email'],
            ['data' => 'created_at', 'title' => 'Created At'],
        ];
    }

    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}