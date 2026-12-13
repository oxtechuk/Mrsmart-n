<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use App\Models\Year;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function getModels(Request $request)
    {
        $models = CarModel::where('brand_id', $request->brand_id)->whereStatus(1)->get();
        return response()->json($models);
    }

    public function getYears(Request $request) 
    {
        // Ideally filter years by model compatibility (if distinct years for that model exist in compat tables)
        // But for starting, list all years or simple filtering.
        // If "Search by Car" implies selecting Make->Model->Year to See Products:
        // Then we should just return relevant years.
        // For now, return all years or years associated with the model? 
        // Let's return all years as per OmniMart style usually.
        // Or better: $model->compatibilities()->select('year_id')...
        // But that's heavy. Let's just return all years for now.
        $years = Year::orderBy('name', 'desc')->get();
        return response()->json($years);
    }
}
