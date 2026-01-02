<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\CreateNewsRequest;
use App\Services\Admin\CreateNewsService;
use App\Models\Medium;
use App\Models\News;
use App\Models\Category;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Services\Admin\UpdateNewsService;


class CreateNewsController extends Controller
{
 public function __construct(private CreateNewsService $service, private UpdateNewsService $updateService) {}

 public function create(Request $request)
    {
     $lang = $request->get('lang', session('locale', 'en'));

      
        $medium = Medium::where('code', $lang)->first();

        $direction = $medium ? $medium->direction : 'ltr';

        $mediums = Medium::all();

        $categories = Category::all();
        return $this->loadAdminView('reporter.create-news', compact('mediums', 'lang', 'direction', 'categories'));
    }
    
 public function store(CreateNewsRequest $request)
{
    try {
        if ($this->service->create($request)) {
            return response()->json([
                'success' => true,
                'message' => 'News article successfully added!',
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Some error occurred while adding news article.',
        ], 500);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage(),
        ]);
    }
}
   public function edit($id)
    {
        try {
            $news = News::findOrFail($id);
            $categories = Category::all();

            return $this->loadAdminView('reporter.edit-news', compact('news', 'categories'));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }


    public function update(UpdateNewsRequest $request, $id)
    {
        try {
            if ($this->updateService->update($request, $id)) {
                return response()->json([
                    'success' => true,
                    'message' => 'News updated successfully!',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to update news article.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

}