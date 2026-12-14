<?php

namespace App\Repositories\Back;

use App\{
    Helpers\ImageHelper,
    Models\PaymentSetting
};

class PaymentSettingRepository
{

    /**
     * Show the data for updating resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function payment()
    {
        $bank = PaymentSetting::whereUniqueKeyword('bank')->first();
        $data['bank'] = $bank;

        $paypal = PaymentSetting::whereUniqueKeyword('paypal')->first();
        $data['paypalData'] = $paypal ? $paypal->convertJsonData() : [];
        $data['paypal'] = $paypal;


        $molly = PaymentSetting::whereUniqueKeyword('mollie')->first();
        $data['mollyData'] = $molly ? $molly->convertJsonData() : [];
        $data['molly'] = $molly;

        $stripe = PaymentSetting::whereUniqueKeyword('stripe')->first();
        $data['stripeData'] = $stripe ? $stripe->convertJsonData() : [];
        $data['stripe'] = $stripe;

        $paytm = PaymentSetting::whereUniqueKeyword('paytm')->first();
        $data['paytmData'] = $paytm ? $paytm->convertJsonData() : [];
        $data['paytm'] = $paytm;

        $sslcommerz = PaymentSetting::whereUniqueKeyword('sslcommerz')->first();
        $data['sslcommerzData'] = $sslcommerz ? $sslcommerz->convertJsonData() : [];
        $data['sslcommerz'] = $sslcommerz;

        $mercadopago = PaymentSetting::whereUniqueKeyword('mercadopago')->first();
        $data['mercadopagoData'] = $mercadopago ? $mercadopago->convertJsonData() : [];
        $data['mercadopago'] = $mercadopago;

        $authorize = PaymentSetting::whereUniqueKeyword('authorize')->first();
        $data['authorizeData'] = $authorize ? $authorize->convertJsonData() : [];
        $data['authorize'] = $authorize;

        $flutterwave = PaymentSetting::whereUniqueKeyword('flutterwave')->first();
        $data['flutterwaveData'] = $flutterwave ? $flutterwave->convertJsonData() : [];
        $data['flutterwave'] = $flutterwave;

        $razorpay = PaymentSetting::whereUniqueKeyword('razorpay')->first();
        $data['razorpayData'] = $razorpay ? $razorpay->convertJsonData() : [];
        $data['razorpay'] = $razorpay;

        $paystack = PaymentSetting::whereUniqueKeyword('paystack')->first();
        $data['paystackData'] = $paystack ? $paystack->convertJsonData() : [];
        $data['paystack'] = $paystack;

        $paytabs = PaymentSetting::whereUniqueKeyword('paytabs')->first();

        $data['paytabsData'] = $paytabs ? $paytabs->convertJsonData() : [];
        $data['paytabs'] = $paytabs;

        $cod = PaymentSetting::whereUniqueKeyword('cod')->first();
        $data['cod'] = $cod;

        $tabby = PaymentSetting::whereUniqueKeyword('tabby')->first();
        $data['tabbyData'] = $tabby ? $tabby->convertJsonData() : [];
        $data['tabby'] = $tabby;

        $tamara = PaymentSetting::whereUniqueKeyword('tamara')->first();
        $data['tamaraData'] = $tamara ? $tamara->convertJsonData() : [];
        $data['tamara'] = $tamara;

        return $data;
    }

    /**
     * Update setting.
     *
     * @param  \App\Http\Requests\PaymentSettingRequest  $request
     * @return void
     */

    public function update($request)
    {

        $input = $request->all();
        $pay_data = PaymentSetting::whereUniqueKeyword($input['unique_keyword'])->first();

        if ($file = $request->file('photo')) {
            $input['photo'] = ImageHelper::handleUpdatedUploadedImage($file, 'images', $pay_data, 'images/', 'photo');
        }



        if ($request->has('pkey')) {

            $info_data = $input['pkey'];

            if ($pay_data->unique_keyword == 'mollie') {
                $paydata = $pay_data->convertJsonData();
                $prev = $paydata['key'];
            }

            if ($pay_data->unique_keyword == 'tabby') {
                $paydata = $pay_data->convertJsonData();
                $prev_public = $paydata['public_key'];
                $prev_secret = $paydata['secret_key'];
                $prev_merchant = $paydata['merchant_code'];
            }

            if ($pay_data->unique_keyword == 'tamara') {
                $paydata = $pay_data->convertJsonData();
                $prev_token = $paydata['token'];
                $prev_mode = $paydata['mode'];
                $prev_country = $paydata['country_code'];
                $prev_currency = $paydata['currency'];
            }



            if (array_key_exists("check_sandbox", $info_data)) {
                $info_data['check_sandbox'] = 1;
            } else {
                if (strpos($pay_data->information, 'check_sandbox') !== false) {
                    $info_data['check_sandbox'] = 0;
                }
            }



            if (array_key_exists("paytm_mode", $info_data)) {
                $info_data['paytm_mode'] = 1;
            } else {
                if (strpos($pay_data->information, 'paytm_mode') !== false) {
                    $info_data['paytm_mode'] = 0;
                }
            }



            $input['information'] = json_encode($info_data);

        }

        if ($request->has('status')) {
            $input['status'] = 1;
        } else {

            $input['status'] = 0;
        }


        $pay_data->update($input);

        if ($pay_data->unique_keyword == 'mollie') {
            $paydata = $pay_data->convertJsonData();
            $this->setEnv('MOLLIE_KEY', $input['pkey']['key'], $prev);
        }

        if ($pay_data->unique_keyword == 'tabby') {
            $this->setEnv('TABBY_PUBLIC_KEY', $input['pkey']['public_key'], $prev_public);
            $this->setEnv('TABBY_SECRET_KEY', $input['pkey']['secret_key'], $prev_secret);
            $this->setEnv('TABBY_MERCHANT_CODE', $input['pkey']['merchant_code'], $prev_merchant);
        }

        if ($pay_data->unique_keyword == 'tamara') {
            $this->setEnv('TAMARA_TOKEN', $input['pkey']['token'], $prev_token);
            $this->setEnv('TAMARA_MODE', $input['pkey']['mode'], $prev_mode);
            $this->setEnv('TAMARA_COUNTRY_CODE', $input['pkey']['country_code'], $prev_country);
            $this->setEnv('TAMARA_CURRENCY', $input['pkey']['currency'], $prev_currency);
        }
    }

    private function setEnv($key, $value, $prev)
    {

        file_put_contents(app()->environmentFilePath(), str_replace(
            $key . '=' . $prev,
            $key . '=' . $value,
            file_get_contents(app()->environmentFilePath())
        ));

    }

}
