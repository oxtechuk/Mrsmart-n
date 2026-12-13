<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\UserCar;
use App\Models\Year;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GarageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (\App\Models\Setting::find(1)->is_garage == 0) {
                 abort(404);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $cars = UserCar::where('user_id', Auth::user()->id)->with(['carModel', 'year'])->get();
        return view('user.garage.index', compact('cars'));
    }

    public function create()
    {
        $brands = Brand::whereStatus(1)->get();
        return view('user.garage.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required', // Needed for UI but assuming car_model_id implies brand
            'car_model_id' => 'required|exists:car_models,id',
            'year_id' => 'required|exists:years,id',
            'vin' => 'nullable|string',
            'name' => 'nullable|string|max:191',
        ]);

        $user = Auth::user();

        // If first car, make default
        $is_default = $user->cars()->count() == 0 ? 1 : 0;

        UserCar::create([
            'user_id' => $user->id,
            'car_model_id' => $request->car_model_id,
            'year_id' => $request->year_id,
            'vin' => $request->vin,
            'name' => $request->name,
            'is_default' => $is_default
        ]);

        return redirect()->route('user.garage.index')->withSuccess(__('Car added successfully.'));
    }

    public function destroy($id)
    {
        $car = UserCar::where('user_id', Auth::user()->id)->findOrFail($id);
        $car->delete();
        return redirect()->back()->withSuccess(__('Car removed successfully.'));
    }

    public function setDefault($id)
    {
        $user = Auth::user();
        // Unset others
        $user->cars()->update(['is_default' => 0]);
        // Set new
        $car = $user->cars()->findOrFail($id);
        $car->update(['is_default' => 1]);
        
        return redirect()->back()->withSuccess(__('Default car updated.'));
    }
}
