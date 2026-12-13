<?php

namespace App\Http\Controllers\User;

use App\{
    Http\Requests\UserRequest,
    Http\Controllers\Controller,
    Repositories\Front\UserRepository
};
use App\Helpers\ImageHelper;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AccountController extends Controller
{

    /**
     * Constructor Method.
     *
     * Setting Authentication
     *
     * @param  \App\Repositories\Back\UserRepository $repository
     *
     */
    public function __construct(UserRepository $repository)
    {
        $this->middleware('auth');
        $this->middleware('localize');
        $this->repository = $repository;
    }

    public function index()
    {
        return view('user.dashboard.dashboard',[
            'allorders' => Order::whereUserId(Auth::user()->id)->count(),
            'pending' => Order::whereUserId(Auth::user()->id)->whereOrderStatus('pending')->count(),
            'progress' => Order::whereUserId(Auth::user()->id)->whereOrderStatus('In Progress')->count(),
            'delivered' => Order::whereUserId(Auth::user()->id)->whereOrderStatus('Delivered')->count(),
            'canceled' => Order::whereUserId(Auth::user()->id)->whereOrderStatus('Canceled')->count(),
            'returned' => Order::whereUserId(Auth::user()->id)->whereOrderStatus('Returned')->count(),
            'recent_orders' => Order::whereUserId(Auth::user()->id)->latest('id')->take(5)->get()

        ]);

    }


    public function profile()
    {
        $user = Auth::user();
        $check_newsletter = Subscriber::where('email',$user->email)->exists();
        return view('user.dashboard.index',[
            'user' => $user,
            'check_newsletter' => $check_newsletter,
        ]);
    }



    public function profileUpdate(UserRequest $request)
    {   
     
        $this->repository->profileUpdate($request);
        Session::flash('success',__('Profile Updated Successfully.'));
        return redirect()->back();
    }

    public function addresses()
    {
        $user = Auth::user();
        return view('user.dashboard.address',[
            'user' => $user
        ]);
    }

    public function billingSubmit(Request $request)
    {

        $request->validate([
            'bill_address1' => 'required|max:100',
            'bill_address2' => 'nullable|max:100',
            'bill_zip'      => 'nullable|max:100',
            'bill_city'      => 'required|max:100',
            'bill_company'   => 'nullable|max:100',
            'bill_country'   => 'required|max:100',
        ]);
        $user =  Auth::user();
        $input = $request->all();
        $user->update($input);
        Session::flash('success',__('Address update successfully'));
        return back();
    }

    public function shippingSubmit(Request $request)
    {
        $request->validate([
            'ship_address1' => 'required|max:100',
            'ship_address2' => 'nullable|max:100',
            'ship_zip'      => 'nullable|max:100',
            'ship_city'      => 'required|max:100',
            'ship_company'   => 'nullable|max:100',
            'ship_country'   => 'required|max:100',
        ]);
        $user =  Auth::user();
        $input = $request->all();
        $user->update($input);
        Session::flash('success',__('Address update successfully'));
        return back();
    }


    public function removeAccount()
    {
        $user = User::where('id',Auth::user()->id)->first();
        ImageHelper::handleDeletedImage($user,'photo','assets/images/');
        $user->delete();
        Session::flash('success',__('Your account successfully remove'));
        return redirect(route('front.index'));
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = [];

        foreach($user->wishlists as $wishlist) {
            $item = $wishlist->item;
            if(!$item) continue;

            if($item->stock > 0 && $item->stock <= 5) {
                $notifications[] = [
                    'icon' => 'fas fa-exclamation-circle text-warning',
                    'title' => __('Low Stock Alert'),
                    'message' => __('Only') . ' ' . $item->stock . ' ' . __('left in stock for') . ' ' . $item->name . '!',
                    'link' => route('front.product', $item->slug),
                    'time' => $wishlist->updated_at
                ];
            }

            if($item->previous_price > 0 && $item->discount_price < $item->previous_price) {
                $notifications[] = [
                    'icon' => 'fas fa-tag text-success',
                    'title' => __('Price Drop Alert'),
                    'message' => $item->name . ' ' . __('is now on sale for') . ' ' . \App\Helpers\PriceHelper::setCurrencyPrice($item->discount_price),
                    'link' => route('front.product', $item->slug),
                    'time' => $wishlist->updated_at
                ];
            }
        }

        if($user->wishlists->count() > 0 && $user->wishlists->first()->item) {
            $cat = $user->wishlists->first()->item->category_id;
            $popular = \App\Models\Item::where('category_id', $cat)->inRandomOrder()->first();
            if($popular) {
                $notifications[] = [
                    'icon' => 'fas fa-fire text-danger',
                    'title' => __('Popular Pick For You'),
                    'message' => $popular->name . ' ' . __('is trending right now. Check it out!'),
                    'link' => route('front.product', $popular->slug),
                    'time' => now()
                ];
            }
        }

        return view('user.dashboard.notifications', compact('user', 'notifications'));
    }
}
