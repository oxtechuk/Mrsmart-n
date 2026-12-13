<?php

namespace App\Http\Controllers\User;

use App\{
    Models\Order,
    Models\TrackOrder,
    Models\ReturnRequest,
    Http\Controllers\Controller
};

use Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    /**
     * Constructor Method.
     *
     * Setting Authentication
     *
     */

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('localize');

    }

    public function index()
    {
        $orders = Order::whereUserId(Auth::user()->id)->latest('id')->get();
        return view('user.order.index',compact('orders'));
    }

  
    public function details($id)
    {
        $user = Auth::user();
        $order = Order::findOrfail($id);
        $cart = json_decode($order->cart, true);
        return view('user.order.invoice',compact('user','order','cart'));
    }

    public function printOrder($id)
    {
        $user = Auth::user();
        $order = Order::findOrfail($id);
        $cart = json_decode($order->cart, true);
        return view('user.order.print',compact('user','order','cart'));
    }

    public function cancelOrder($id)
    {
        $user = Auth::user();
        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        if ($order->order_status != 'Pending') {
            return back()->with('error', __('Order cannot be canceled as it is already being processed or delivered.'));
        }

        $order->update(['order_status' => 'Canceled']);

        TrackOrder::create([
            'title' => 'Canceled',
            'order_id' => $order->id
        ]);

        return redirect()->route('user.order.index')->with('success', __('Order has been canceled successfully.'));
    }

    public function returnProduct($id, $item_id)
    {
        $user = Auth::user();
        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $cart = json_decode($order->cart, true);
        
        $item = null;
        $max_quantity = 0;
        foreach ($cart as $key => $cartItem) {
            if ($key == $item_id) {
                $item = $cartItem;
                $max_quantity = $cartItem['qty'];
                break;
            }
        }

        if (!$item) {
            return back()->with('error', __('Item not found in this order.'));
        }

        // Calculate already returned quantity
        $returned_qty = ReturnRequest::where('order_id', $order->id)
            ->where('item_id', $item_id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->sum('quantity');
        
        $available_qty = $max_quantity - $returned_qty;

        if ($available_qty <= 0) {
            return back()->with('error', __('You have already requested a return for all quantities of this item.'));
        }

        return view('user.order.return', compact('user', 'order', 'item', 'item_id', 'available_qty'));
    }

    public function returnProductSubmit(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
            'item_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:1000'
        ]);

        $user = Auth::user();
        $order = Order::where('id', $request->order_id)->where('user_id', $user->id)->firstOrFail();
        $cart = json_decode($order->cart, true);

        $item = null;
        $max_quantity = 0;
        $variation = null;
        foreach ($cart as $key => $cartItem) {
            if ($key == $request->item_id) {
                $item = $cartItem;
                $max_quantity = $cartItem['qty'];
                if(isset($cartItem['attribute']['names']) && count($cartItem['attribute']['names']) > 0) {
                    $variation = json_encode($cartItem['attribute']);
                }
                break;
            }
        }

        if (!$item) {
            return back()->with('error', __('Item not found in this order.'));
        }

        // Calculate already returned quantity
        $returned_qty = ReturnRequest::where('order_id', $order->id)
            ->where('item_id', $request->item_id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->sum('quantity');
        
        $available_qty = $max_quantity - $returned_qty;

        if ($request->quantity > $available_qty) {
            return back()->with('error', __('You cannot return more than the ordered quantity.'));
        }

        ReturnRequest::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'item_id' => $request->item_id,
            'variation' => $variation,
            'quantity' => $request->quantity,
            'reason' => $request->reason,
            'status' => 'Pending'
        ]);

        return redirect()->route('user.order.invoice', $order->id)->with('success', __('Return request submitted successfully. It is now pending approval.'));
    }
}
