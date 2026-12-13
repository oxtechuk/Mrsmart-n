<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\PartRequest;
use Illuminate\Http\Request;

class PartRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permissions:Manage Orders,Customer Care');
    }

    public function index()
    {
        $datas = PartRequest::latest('id')->get();
        return view('back.part_request.index', compact('datas'));
    }

    public function delete($id)
    {
        $data = PartRequest::findOrFail($id);
        if($data->image && file_exists('assets/images/requests/'.$data->image)){
            unlink('assets/images/requests/'.$data->image);
        }
        $data->delete();
        return redirect()->back()->withSuccess(__('Part Request Deleted Successfully.'));
    }

    public function status($id, $status)
    {
        $data = PartRequest::findOrFail($id);
        $data->update(['status' => $status]);
        return redirect()->back()->withSuccess(__('Status Updated Successfully.'));
    }
}
