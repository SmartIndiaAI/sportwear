<?php

namespace App\Services;

use Razorpay\Api\Api;
use Exception;

class PaymentService
{
    private $api;

    public function __construct()
    {
        $this->api = new Api(
            \App\Models\SystemSetting::get('razorpay_key_id'), 
            \App\Models\SystemSetting::get('razorpay_key_secret')
        );
    }

    public function createRazorpayOrder($amount, $receiptId)
    {
        try {
            $orderData = [
                'receipt'         => $receiptId,
                'amount'          => $amount * 100, // amount in the smallest currency unit (paise)
                'currency'        => 'INR',
                'payment_capture' => 1 // auto capture
            ];

            return $this->api->order->create($orderData);
        } catch (Exception $e) {
            return null;
        }
    }

    public function verifySignature($data)
    {
        try {
             $attributes = [
                'razorpay_order_id' => $data['razorpay_order_id'],
                'razorpay_payment_id' => $data['razorpay_payment_id'],
                'razorpay_signature' => $data['razorpay_signature']
            ];

            $this->api->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
