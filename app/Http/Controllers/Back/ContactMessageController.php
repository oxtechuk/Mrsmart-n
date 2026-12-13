<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permissions:Customer Care,Manage Site');
    }

    public function index()
    {
        $datas = ContactMessage::latest('id')->get();
        return view('back.contact_message.index', compact('datas'));
    }

    public function delete($id)
    {
        $data = ContactMessage::findOrFail($id);
        $data->delete();
        return redirect()->back()->withSuccess(__('Contact Message Deleted Successfully.'));
    }

    public function status($id, $status)
    {
        $data = ContactMessage::findOrFail($id);
        $data->update(['status' => $status]);
        return redirect()->back()->withSuccess(__('Status Updated Successfully.'));
    }
}
