<?php

namespace App\Http\Controllers\Payment;

use App\Helpers\EmailHelper;
use App\Helpers\PriceHelper;
use App\Helpers\SmsHelper;
use App\Http\Controllers\Controller;
use App\Jobs\EmailSendJob;
use App\Models\Currency;
use App\Models\Item;
use App\Models\Notification;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Models\PromoCode;
use App\Models\Setting;
use App\Models\ShippingService;
use App\Models\State;
use App\Models\TrackOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Maree\Tamara\Tamara;

class TamaraController extends Controller
{
    public function store(Request $request)
    {

        $state = State::whereStatus(1)->count() != 0 ? 'required' : '';
        $shipping = ShippingService::whereStatus(1)->count() == 0 || PriceHelper::CheckDigital() == true ? 'required' : '';

        $request->validate([
            'state_id' => $state,
            "shipping_id" => $shipping,
        ]);

        PriceHelper::checkCheckout($request);

        if (Session::has('currency')) {
            $currency = Currency::findOrFail(Session::get('currency'));
        } else {
            $currency = Currency::where('is_default', 1)->first();
        }

        $supported = ['SAR', 'ريال', 'AED', 'درهم', 'KWD', 'BHD'];
        if (!in_array($currency->name, $supported)) {
            \Illuminate\Support\Facades\Log::error('Tamara Rejection: Currency ' . $currency->name . ' is not supported by Tamara.');
            Session::flash('error', __('Currency :name Not Supported By Tamara.', ['name' => $currency->name]));
            return redirect()->back();
        }

        $user = Auth::user();
        $setting = Setting::first();
        $cart = Session::get('cart');

        $total_tax = 0;
        $cart_total = 0;
        $total = 0;
        $option_price = 0;

        foreach ($cart as $key => $items) {
            $total += $items['main_price'] * $items['qty'];
            $option_price += $items['attribute_price'];
            $cart_total = $total + $option_price;
            $item = Item::findOrFail($key);
            if ($item->tax) {
                $total_tax += $item::taxCalculate($item) * $items['qty'];
            }
        }

        if (PriceHelper::CheckDigital()) {
            $shipping_service = ShippingService::findOrFail($request['shipping_id']);
        } else {
            $shipping_service = null;
        }

        $discount = [];
        if (Session::has('coupon')) {
            $discount = Session::get('coupon');
        }

        $grand_total = ($cart_total + ($shipping_service ? $shipping_service->price : 0)) + $total_tax;
        $grand_total = $grand_total - ($discount ? $discount['discount'] : 0);
        $grand_total += PriceHelper::StatePrce($request->state_id, $cart_total);
        $total_amount = PriceHelper::setConvertPrice($grand_total);

        $billing = Session::get('billing_address');
        $shipping_address = Session::get('shipping_address');

        $order_num = Str::random(10);

        $order_data = [
            'order_num' => $order_num,
            'total' => $total_amount,
            'notes' => 'E-commerce order',
            'discount_name' => $discount ? $discount['code']['title'] : '',
            'discount_amount' => $discount ? $discount['discount'] : 0,
            'vat_amount' => PriceHelper::setConvertPrice($total_tax),
            'shipping_amount' => PriceHelper::setConvertPrice($shipping_service ? $shipping_service->price : 0)
        ];

        $products = [];
        foreach ($cart as $key => $cart_item) {
            $item = Item::findOrFail($key);
            $products[] = [
                'id' => $item->id,
                'type' => 'physical',
                'name' => $item->name,
                'sku' => $item->sku,
                'image_url' => asset('assets/images/' . $item->photo),
                'quantity' => $cart_item['qty'],
                'unit_price' => PriceHelper::setConvertPrice($cart_item['main_price'] + $cart_item['attribute_price']),
                'discount_amount' => 0,
                'tax_amount' => 0,
                'total' => PriceHelper::setConvertPrice($cart_item['main_price'] + $cart_item['attribute_price']) * $cart_item['qty']
            ];
        }

        $consumer = [
            'first_name' => $billing['bill_first_name'],
            'last_name' => $billing['bill_last_name'],
            'phone' => $billing['bill_phone'],
            'email' => $billing['bill_email']
        ];

        $billing_addr = [
            'first_name' => $billing['bill_first_name'],
            'last_name' => $billing['bill_last_name'],
            'line1' => $billing['bill_address1'],
            'city' => $billing['bill_city'],
            'phone' => $billing['bill_phone']
        ];

        $shipping_addr = [
            'first_name' => $shipping_address['ship_first_name'] ?? $billing['bill_first_name'],
            'last_name' => $shipping_address['ship_last_name'] ?? $billing['bill_last_name'],
            'line1' => $shipping_address['ship_address1'] ?? $billing['bill_address1'],
            'city' => $shipping_address['ship_city'] ?? $billing['bill_city'],
            'phone' => $shipping_address['ship_phone'] ?? $billing['bill_phone']
        ];

        $urls = [
            'success' => route('front.tamara.callback') . '?paymentStatus=approved',
            'failure' => route('front.tamara.callback') . '?paymentStatus=failed',
            'cancel' => route('front.tamara.callback') . '?paymentStatus=canceled',
            'notification' => route('front.tamara.callback') . '?paymentStatus=notification'
        ];

        try {
            Log::channel('tamara')->info('Tamara Checkout Session Request:', [
                'order_data' => $order_data,
                'products' => $products,
                'consumer' => $consumer,
                'billing_addr' => $billing_addr,
                'shipping_addr' => $shipping_addr
            ]);

            $response = (new Tamara())->createCheckoutSession($order_data, $products, $consumer, $billing_addr, $shipping_addr, $urls);

            Log::channel('tamara')->info('Tamara Checkout Session Response:', ['response' => $response]);

            if (isset($response['checkout_url'])) {
                Session::put('tamara_order_num', $order_num);
                Session::put('tamara_data', [
                    'state_id' => $request->state_id,
                    'shipping_id' => $request->shipping_id,
                    'cart' => $cart,
                    'discount' => $discount,
                    'shipping_service' => $shipping_service,
                    'total_tax' => $total_tax,
                    'total_amount' => $total_amount,
                    'state_price' => PriceHelper::StatePrce($request->state_id, $cart_total)
                ]);
                return redirect()->to($response['checkout_url']);
            } else {
                return back()->with('error', __('Tamara is not available for this order.'));
            }
        } catch (\Exception $e) {
            Log::channel('tamara')->error('Tamara Checkout Session Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', $e->getMessage());
        }
    }

    public function callback(Request $request)
    {
        Log::channel('tamara')->info('Tamara Callback Received:', ['request_all' => $request->all()]);

        $status = $request->paymentStatus;
        $order_num = Session::get('tamara_order_num');

        if ($status == 'approved' && $order_num) {
            $tamara_data = Session::get('tamara_data');
            $user = Auth::user();
            $setting = Setting::first();

            $orderData['state'] = $tamara_data['state_id'] ? json_encode(State::findOrFail($tamara_data['state_id']), true) : null;
            $orderData['cart'] = json_encode($tamara_data['cart'], true);
            $orderData['discount'] = json_encode($tamara_data['discount'], true);
            $orderData['shipping'] = json_encode($tamara_data['shipping_service'], true);
            $orderData['tax'] = $tamara_data['total_tax'];
            $orderData['state_price'] = $tamara_data['state_price'];
            $orderData['shipping_info'] = json_encode(Session::get('shipping_address'), true);
            $orderData['billing_info'] = json_encode(Session::get('billing_address'), true);
            $orderData['payment_method'] = 'Tamara';
            $orderData['txnid'] = $order_num;
            $orderData['user_id'] = isset($user) ? $user->id : 0;
            $orderData['payment_status'] = 'Paid';
            $orderData['order_status'] = 'Pending';
            $orderData['transaction_number'] = Str::random(10);
            $orderData['currency_sign'] = PriceHelper::setCurrencySign();
            $orderData['currency_value'] = PriceHelper::setCurrencyValue();

            $order = Order::create($orderData);

            $new_txn = 'ORD-' . str_pad(Carbon::now()->format('Ymd'), 4, '0000', STR_PAD_LEFT) . '-' . $order->id;
            $order->transaction_number = $new_txn;
            $order->save();

            PriceHelper::Transaction($order->id, $order->transaction_number, EmailHelper::getEmail(), PriceHelper::OrderTotal($order, 'trns'));
            PriceHelper::LicenseQtyDecrese($tamara_data['cart']);

            if (Session::has('copon')) {
                $code = PromoCode::find(Session::get('copon')['code']['id']);
                $code->no_of_times--;
                $code->update();
            }

            TrackOrder::create([
                'title' => 'Pending',
                'order_id' => $order->id,
            ]);

            Notification::create([
                'order_id' => $order->id
            ]);

            $emailData = [
                'to' => EmailHelper::getEmail(),
                'type' => "Order",
                'user_name' => isset($user) ? $user->displayName() : Session::get('billing_address')['bill_first_name'],
                'order_cost' => $tamara_data['total_amount'],
                'transaction_number' => $order->transaction_number,
                'site_title' => $setting->title,
            ];

            if ($setting->is_twilio == 1) {
                $sms = new SmsHelper();
                $user_number = json_decode($order->billing_info, true)['bill_phone'];
                if ($user_number) {
                    $sms->SendSms($user_number, "'purchase'", $order->transaction_number);
                }
            }

            if ($setting->is_queue_enabled == 1) {
                dispatch(new EmailSendJob($emailData, "template"));
            } else {
                $email = new EmailHelper();
                $email->sendTemplateMail($emailData, "template");
            }

            Session::put('order_id', $order->id);
            Session::forget('cart');
            Session::forget('discount');
            Session::forget('coupon');
            Session::forget('tamara_order_num');
            Session::forget('tamara_data');

            return redirect(route('front.checkout.success'));
        }

        return redirect(route('front.checkout.payment'))->with('error', __('Payment Failed or Cancelled.'));
    }
}
