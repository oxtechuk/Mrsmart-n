<?php

namespace App\Repositories\Back;

use App\{
    Models\SubChildCategory,
    Helpers\ImageHelper
};

class SubChildCategoryRepository
{
    /**
     * Store category.
     *
     * @param  \App\Http\Requests\SubChildCategoryRequest  $request
     * @return void
     */
    public function store($request)
    {
        $input = $request->all();
        SubChildCategory::create($input);
    }

    /**
     * Update category.
     *
     * @param  \App\Models\SubChildCategory  $subchildcategory
     * @param  \App\Http\Requests\SubChildCategoryRequest  $request
     * @return void
     */
    public function update($subchildcategory, $request)
    {
        $input = $request->all();
        $subchildcategory->update($input);
    }

    /**
     * Delete category.
     *
     * @param  \App\Models\SubChildCategory  $subchildcategory
     * @return void
     */
    public function delete($subchildcategory)
    {
        $subchildcategory->delete();
    }
}
