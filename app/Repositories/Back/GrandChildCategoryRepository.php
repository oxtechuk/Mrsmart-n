<?php

namespace App\Repositories\Back;

use App\{
    Models\GrandChildCategory,
    Helpers\ImageHelper
};

class GrandChildCategoryRepository
{
    /**
     * Store category.
     *
     * @param  \App\Http\Requests\GrandChildCategoryRequest  $request
     * @return void
     */
    public function store($request)
    {
        $input = $request->all();
        GrandChildCategory::create($input);
    }

    /**
     * Update category.
     *
     * @param  \App\Models\GrandChildCategory  $grandchildcategory
     * @param  \App\Http\Requests\GrandChildCategoryRequest  $request
     * @return void
     */
    public function update($grandchildcategory, $request)
    {
        $input = $request->all();
        $grandchildcategory->update($input);
    }

    /**
     * Delete category.
     *
     * @param  \App\Models\GrandChildCategory  $grandchildcategory
     * @return void
     */
    public function delete($grandchildcategory)
    {
        $grandchildcategory->delete();
    }
}
