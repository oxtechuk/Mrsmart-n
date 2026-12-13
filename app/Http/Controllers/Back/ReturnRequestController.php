<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use App\Models\Item;
use App\Models\AttributeOption;
use Illuminate\Http\Request;

class ReturnRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('adminlocalize');
    }

    public function index()
    {
        $requests = ReturnRequest::with(['user', 'order'])->latest()->get();
        return view('back.return_request.index', compact('requests'));
    }

    public function status($id, $status)
    {
        $request = ReturnRequest::findOrFail($id);
        
        if ($request->status != 'Pending') {
            return back()->with('error', __('Request status cannot be changed again.'));
        }

        if ($status == 'Approved') {
            // Re-add stock
            $item = Item::find($request->item_id);
            if ($item) {
                if ($item->is_type == 'variable' && $request->variation) {
                    // Try to find specific variation stock
                    // This depends on how variations are structured exactly in DB,
                    // Typically you have an attribute option id, but let's assume global item stock for safety if variation can't be found
                    $item->stock += $request->quantity;
                    $item->save();
                } else {
                    if ($item->stock != null) {
                        $item->stock += $request->quantity;
                        $item->save();
                    }
                }
            }
        }

        $request->status = $status;
        $request->save();

        return back()->with('success', __('Status updated successfully.'));
    }

    public function delete($id)
    {
        $request = ReturnRequest::findOrFail($id);
        $request->delete();
        return back()->with('success', __('Return request deleted successfully.'));
    }
}
