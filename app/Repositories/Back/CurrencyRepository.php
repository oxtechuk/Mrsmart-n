<?php

namespace App\Repositories\Back;

use App\{
    Models\Currency,
    Helpers\ImageHelper
};

class CurrencyRepository
{

    /**
     * Store Currency.
     *
     * @param  \App\Http\Requests\CurrencyRequest  $request
     * @return void
     */

    public function store($request)
    {
        $input = $request->all();
        $input['flag'] = ImageHelper::handleUploadedImage($request->file('flag'),'images');
        Currency::create($input);
    }

    /**
     * Update Currency.
     *
     * @return void
     */

    public function update($currency, $request)
    {
        $input = $request->all();
        if ($file = $request->file('flag')) {
            $input['flag'] = ImageHelper::handleUpdatedUploadedImage($file,'images',$currency,'images','flag');
        }
        $currency->update($input);
    }

    /**
     * Delete currency.
     *
     * @param  Currency  $currency
     * @return void
     */

    public function delete($currency)
    {
        ImageHelper::handleDeletedImage($currency,'flag','images');
        $currency->delete();
    }

}
