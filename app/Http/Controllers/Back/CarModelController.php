<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Requests\CarModelRequest;

class CarModelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
    }

    public function index()
    {
        $datas = CarModel::with('brand')->orderBy('id', 'desc')->get();
        return view('back.car_model.index', compact('datas'));
    }

    public function create()
    {
        $brands = Brand::whereStatus(1)->get();
        return view('back.car_model.create', compact('brands'));
    }

    public function store(CarModelRequest $request)
    {
        CarModel::create($request->all());
        return redirect()->route('back.car_model.index')->withSuccess(__('New Model Added Successfully.'));
    }

    public function edit(CarModel $carModel)
    {
        $brands = Brand::whereStatus(1)->get();
        return view('back.car_model.edit', compact('carModel', 'brands'));
    }

    public function update(CarModelRequest $request, CarModel $carModel)
    {
        $carModel->update($request->all());
        return redirect()->route('back.car_model.index')->withSuccess(__('Model Updated Successfully.'));
    }

    public function destroy(CarModel $carModel)
    {
        $carModel->delete();
        return redirect()->route('back.car_model.index')->withSuccess(__('Model Deleted Successfully.'));
    }

    public function status(CarModel $carModel, $status)
    {
        $carModel->update(['status' => $status]);
        return redirect()->route('back.car_model.index')->withSuccess(__('Status Updated Successfully.'));
    }

    // AJAX Endpoint
    public function getModels(Request $request)
    {
        $models = CarModel::where('brand_id', $request->brand_id)->whereStatus(1)->get();
        return response()->json($models);
    }
}
