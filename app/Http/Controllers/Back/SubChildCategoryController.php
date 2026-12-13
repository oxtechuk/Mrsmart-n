<?php

namespace App\Http\Controllers\Back;

use App\{
    Models\Category,
    Models\Subcategory,
    Models\ChieldCategory,
    Models\SubChildCategory,
    Repositories\Back\SubChildCategoryRepository,
    Http\Requests\SubChildCategoryRequest,
    Http\Controllers\Controller
};
use Illuminate\Http\Request;

class SubChildCategoryController extends Controller
{
    private $repository;

    public function __construct(SubChildCategoryRepository $repository)
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
        $this->repository = $repository;
    }

    public function index()
    {
        return view('back.subchildcategory.index', [
            'datas' => SubChildCategory::with(['category', 'subcategory', 'childcategory'])->orderBy('id', 'desc')->get()
        ]);
    }

    public function create()
    {
        return view('back.subchildcategory.create', [
            'categories' => Category::whereStatus(1)->get()
        ]);
    }

    public function store(SubChildCategoryRequest $request)
    {
        $this->repository->store($request);
        return redirect()->route('back.subchildcategory.index')->withSuccess(__('New Sub-Child Category Added Successfully.'));
    }

    public function status($id, $status)
    {
        SubChildCategory::find($id)->update(['status' => $status]);
        return redirect()->route('back.subchildcategory.index')->withSuccess(__('Status Updated Successfully.'));
    }

    public function edit(SubChildCategory $subchildcategory)
    {
        return view('back.subchildcategory.edit', [
            'subchildcategory' => $subchildcategory,
            'categories' => Category::whereStatus(1)->get()
        ]);
    }

    public function update(SubChildCategoryRequest $request, SubChildCategory $subchildcategory)
    {
        $this->repository->update($subchildcategory, $request);
        return redirect()->route('back.subchildcategory.index')->withSuccess(__('Sub-Child Category Updated Successfully.'));
    }

    public function destroy(SubChildCategory $subchildcategory)
    {
        $this->repository->delete($subchildcategory);
        return redirect()->route('back.subchildcategory.index')->withSuccess(__('Sub-Child Category Deleted Successfully.'));
    }
}
