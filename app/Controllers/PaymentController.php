<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Orders;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentController extends BaseController
{
   public function purchase()
{
    $product_id = $this->request->getGet('product_id');
    $customer_session_id = session()->get('customer_id');

    $orders = new Orders();
    $orders->insert([
        'product_id' => $product_id,
        'customer_id' => $customer_session_id,
    ]);

    return view('razorpay_checkout', ['payment_id' => $product_id]);
}

}
