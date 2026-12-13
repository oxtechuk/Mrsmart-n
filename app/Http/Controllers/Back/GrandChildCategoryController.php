<?php

namespace App\Http\Controllers\Back;

use App\{
    Models\Category,
    Models\Subcategory,
    Models\ChieldCategory,
    Models\SubChildCategory,
    Models\GrandChildCategory,
    Repositories\Back\GrandChildCategoryRepository,
    Http\Requests\GrandChildCategoryRequest,
    Http\Controllers\Controller
};
use Illuminate\Http\Request;

class GrandChildCategoryController extends Controller
{
    private $repository;

    public function __construct(GrandChildCategoryRepository $repository)
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
        $this->repository = $repository;
    }

    public function index()
    {
        return view('back.grandchildcategory.index', [
            'datas' => GrandChildCategory::with(['category', 'subcategory', 'childcategory', 'subchildcategory'])->orderBy('id', 'desc')->get()
        ]);
    }

    public function create()
    {
        return view('back.grandchildcategory.create', [
            'categories' => Category::whereStatus(1)->get()
        ]);
    }

    public function store(GrandChildCategoryRequest $request)
    {
        $this->repository->store($request);
        return redirect()->route('back.grandchildcategory.index')->withSuccess(__('New Grand-Child Category Added Successfully.'));
    }

    public function status($id, $status)
    {
        GrandChildCategory::find($id)->update(['status' => $status]);
        return redirect()->route('back.grandchildcategory.index')->withSuccess(__('Status Updated Successfully.'));
    }

    public function edit(GrandChildCategory $grandchildcategory)
    {
        return view('back.grandchildcategory.edit', [
            'grandchildcategory' => $grandchildcategory,
            'categories' => Category::whereStatus(1)->get()
        ]);
    }

    public function update(GrandChildCategoryRequest $request, GrandChildCategory $grandchildcategory)
    {
        $this->repository->update($grandchildcategory, $request);
        return redirect()->route('back.grandchildcategory.index')->withSuccess(__('Grand-Child Category Updated Successfully.'));
    }

    public function destroy(GrandChildCategory $grandchildcategory)
    {
        $this->repository->delete($grandchildcategory);
        return redirect()->route('back.grandchildcategory.index')->withSuccess(__('Grand-Child Category Deleted Successfully.'));
    }
}
