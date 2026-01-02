<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\CreateUserService;
use App\Services\Admin\UpdateUserService;
use App\Http\Requests\Admin\UpdateUserRequest;

use App\Http\Requests\Admin\CreateUserRequest;
use App\DataTables\UsersDataTable;
use App\Models\User;

class UserController extends Controller
{

    public function __construct(private CreateUserService $service,  private UpdateUserService $updateUserService) {}

    public function create()
    {
        return $this->loadAdminView('users.create-user');
    }

    public function store(CreateUserRequest $request)
    {
        try {
            $user = $this->service->create($request);
            return $user;

            return response()->json([
                'success' => true,
                'message' => 'User created successfully!',
                'data' => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }



    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->render('admin.templates.users.view-user');
    }

    public function viewUser()
    {
        $users = $this->service->getAllUsers();
        return $this->loadAdminView('users.view-user', ['users' => $users]);
    }
    public function delete($id)
    {
        $isDeleted = User::destroy($id);
        if (!$isDeleted) {
            return redirect()->back()->with('error', 'Category not found.');
        }
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function edit($id)
    {
          
        $user = User::findOrFail($id);
        return $this->loadAdminView('users.edit-user', ['user' => $user]);
    }

  public function update(UpdateUserRequest $request, $id)
  {
        $response = $this->updateUserService->update($request, $id);
     return response()->json($response); 
  }

}