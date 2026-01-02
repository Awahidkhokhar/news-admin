<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateNewsRequest;
use App\Models\Medium;
use App\Models\News;
use App\Models\Category;
use App\Services\Admin\CreateNewsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\DataTables\NewsDataTable;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Services\Admin\UpdateNewsService;

class NewsController extends Controller
{
    public function __construct(private CreateNewsService $service, private UpdateNewsService $updateService) {}

    public function viewTable(Request $request, NewsDataTable $dataTable)
    {
        $lang = $request->get('lang', session('locale', 'en'));

        App::setLocale($lang);
        session(['locale' => $lang]);

        $mediums = Medium::all();

        return $dataTable->render('admin.templates.news.view-news-article', compact('mediums'));
    }

    public function create(Request $request)
    {
        $lang = $request->get('lang', session('locale', 'en'));

        $medium = Medium::where('code', $lang)->first();
        $direction = $medium ? $medium->direction : 'ltr';

        $mediums = Medium::all();
        $categories = Category::all();

        return $this->loadAdminView('news.add-news-article', compact('mediums', 'lang', 'direction', 'categories'));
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
            ], 500);
        }
    }

    public function edit($id)
    {
        try {
            $news = News::findOrFail($id);
            $categories = Category::all();

            return $this->loadAdminView('news.edit-news-article', compact('news', 'categories'));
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

    public function delete($id)
    {
        try {
            $news = News::findOrFail($id);

            if (!empty($news->featured_image)) {
                $imagePath = storage_path('app/public/' . $news->featured_image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $news->delete();

            return redirect()->back()->with('success', 'News deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}