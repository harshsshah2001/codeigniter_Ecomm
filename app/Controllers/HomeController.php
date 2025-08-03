<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Carttable;
use CodeIgniter\HTTP\ResponseInterface;

class HomeController extends BaseController
{
    public function cart()
    {
        if(!session()->has('customer_id')){
            return redirect()->to('/login')->with('error', 'Please login to view your cart.');
        }

        $customerId = session()->get('customer_id');
        $productId = $this->request->getGet('product_id');

        $Carttable = new Carttable();
       
        if ($productId) {
    // Check if already in cart
    $exists = $Carttable->where('customer_id', $customerId)
                        ->where('product_id', $productId)
                        ->first();

    if (!$exists) {
        $Carttable->insert([
            'customer_id' => $customerId,
            'product_id' => $productId
        ]);
    }
}


        $products = $Carttable->select('admin_products.*')
                      ->join('admin_products', 'admin_products.id = carttable.product_id')
                      ->where('carttable.customer_id', $customerId)
                      ->findAll();


                              return view('cart', ['products' => $products]);
    }

}
