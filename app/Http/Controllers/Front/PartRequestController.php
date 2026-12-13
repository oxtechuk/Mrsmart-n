<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PartRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartRequestController extends Controller
{
    public function index() {
        if (\App\Models\Setting::find(1)->is_part_request == 0) {
            abort(404);
        }
        $brands = Brand::whereStatus(1)->get();
        $categories = Category::whereStatus(1)->get();
        return view('front.request_part', compact('brands', 'categories'));
    }

    public function store(Request $request) {
        if (\App\Models\Setting::find(1)->is_part_request == 0) {
            abort(404);
        }
        $request->validate([
            'phone' => 'required',
            'part_name' => 'required',
            'category_id' => 'required',
            'quantity' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $input = $request->all();
        if(Auth::check()) {
            $input['user_id'] = Auth::user()->id;
            $input['name'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
            $input['email'] = Auth::user()->email;
            $input['phone'] = $request->phone ?? Auth::user()->phone; // Use input phone priority
        }

        if ($file = $request->file('image')) {
            $name = time() . $file->getClientOriginalName();
            $file->move(public_path('assets/images/requests'), $name);
            $input['image'] = $name;
        }

        PartRequest::create($input);

        return redirect()->back()->withSuccess(__('Request Submitted Successfully. We will contact you soon.'));
    }
}
