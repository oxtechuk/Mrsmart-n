<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPartner;
use App\Models\EstimatedDelivery;
use App\Models\ReturnPolicy;
use Illuminate\Http\Request;
use App\Helpers\ImageHelper;

class ShippingPropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
    }

    public function index()
    {
        $delivery_partners = DeliveryPartner::orderBy('id', 'desc')->get();
        $estimated_deliveries = EstimatedDelivery::orderBy('id', 'desc')->get();
        $return_policies = ReturnPolicy::orderBy('id', 'desc')->get();

        return view('back.shipping_property.index', compact('delivery_partners', 'estimated_deliveries', 'return_policies'));
    }

    // Delivery Partner Methods
    public function store_delivery_partner(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'logo' => 'image',
        ]);

        $input = $request->all();
        if ($file = $request->file('logo')) {
            $input['logo'] = ImageHelper::handleUploadedImage($file, 'images');
        }

        DeliveryPartner::create($input);

        return redirect()->back()->withSuccess(__('New Delivery Partner Added Successfully.'));
    }

    public function update_delivery_partner(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'logo' => 'image',
        ]);

        $partner = DeliveryPartner::findOrFail($id);
        $input = $request->all();
        if ($file = $request->file('logo')) {
            $input['logo'] = ImageHelper::handleUpdatedUploadedImage($file, 'images', $partner, 'images/', 'logo');
        }

        $partner->update($input);

        return redirect()->back()->withSuccess(__('Delivery Partner Updated Successfully.'));
    }

    public function delete_delivery_partner($id)
    {
        $partner = DeliveryPartner::findOrFail($id);
        ImageHelper::handleDeletedImage($partner, 'logo', 'images');
        $partner->delete();

        return redirect()->back()->withSuccess(__('Delivery Partner Deleted Successfully.'));
    }

    // Estimated Delivery Methods
    public function store_estimated_delivery(Request $request)
    {
        $request->validate([
            'duration' => 'required|max:255',
        ]);

        EstimatedDelivery::create($request->all());

        return redirect()->back()->withSuccess(__('New Estimated Delivery Interval Added Successfully.'));
    }

    public function update_estimated_delivery(Request $request, $id)
    {
        $request->validate([
            'duration' => 'required|max:255',
        ]);

        EstimatedDelivery::findOrFail($id)->update($request->all());

        return redirect()->back()->withSuccess(__('Estimated Delivery Interval Updated Successfully.'));
    }

    public function delete_estimated_delivery($id)
    {
        EstimatedDelivery::findOrFail($id)->delete();
        return redirect()->back()->withSuccess(__('Estimated Delivery Interval Deleted Successfully.'));
    }

    // Return Policy Methods
    public function store_return_policy(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        ReturnPolicy::create($request->all());

        return redirect()->back()->withSuccess(__('New Return Policy Added Successfully.'));
    }

    public function update_return_policy(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        ReturnPolicy::findOrFail($id)->update($request->all());

        return redirect()->back()->withSuccess(__('Return Policy Updated Successfully.'));
    }

    public function delete_return_policy($id)
    {
        ReturnPolicy::findOrFail($id)->delete();
        return redirect()->back()->withSuccess(__('Return Policy Deleted Successfully.'));
    }

    public function status($model, $id, $status)
    {
        $models = [
            'delivery_partner' => DeliveryPartner::class,
            'estimated_delivery' => EstimatedDelivery::class,
            'return_policy' => ReturnPolicy::class,
        ];

        if (isset($models[$model])) {
            $models[$model]::findOrFail($id)->update(['status' => $status]);
            return redirect()->back()->withSuccess(__('Status Updated Successfully.'));
        }

        return redirect()->back()->withError(__('Invalid Model.'));
    }
}
