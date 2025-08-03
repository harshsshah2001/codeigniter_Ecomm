<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Admin\AdminProduct;
use App\Models\AdminAuth;
use App\Models\Customer;
use App\Models\Orders;
use CodeIgniter\HTTP\ResponseInterface;

use function PHPUnit\Framework\returnSelf;

class AdminController extends BaseController
{
    public function admin_dashboard()
    {
        if(!session()->has('admin_id')){
            return redirect()->to('admin/admin_login')->with('error', 'Please login to access the admin dashboard.');
        }

        $customer_data = new Customer();

        $customer_datas = $customer_data->findAll();
        return view('admin/admin_dashboard',['customer_datas' => $customer_datas]);
    }

    public function products(){
        return view('Admin/admin_products');
    }

    public function productsPost(){

        $products = new AdminProduct();

        $file = $this->request->getFile('image');

        if($file->isValid() && !$file->hasMoved()){
            $imageName = $file->getRandomName();
            $file->move('public/admin/uploads',$imageName);
        }

        $data = [
            'image'=>$imageName,
            'title'=>$this->request->getPost('title'),
            'body'=>$this->request->getPost('body'),
        ];

if ($products->insert($data)) {
            return redirect()->to('/admin/products')->with('success', 'Product added successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to add product. Please try again.');
        }
    }


    public function login()
    {
        return view('Admin/admin_login');
    }

    public function loginPost(){
        $email = $this->request->getPost('email');
        $password= $this->request->getPost('password');
    
        $admin = new AdminAuth();

        $admindata = $admin->where('email',$email)->first();

        if($admindata && $admindata['password'] === $password){
            session()->set('admin_id',$admindata['id']);
            session()->set('admin_email',$admindata['email']);

            return redirect()->to('/admin/dashboard')->with('success', 'Login successful!');
        }
        else{
            return redirect()->back()->with('error','Invalid email or password');
        }
    }

    public function delete_customer(){
        $usermodel = new Customer();
        $id= $this->request->getGet('id');
        if($usermodel->delete($id)){
            return redirect()->to('/admin/admin_dashboard')->with('success', 'Customer deleted successfully!');
        }
    }

    public function logout(){
        session()->remove(['admin_id','admin_email']);
        return view('admin/admin_login',['success', 'Logout successful!']);
    }

    public function orders()
{
    $orders = new \App\Models\Orders();

    $data['orders_all_data'] = $orders
        ->select('orders.*, customers.name as customer_name, admin_products.title, admin_products.image')
        ->join('customers', 'customers.id = orders.customer_id')
        ->join('admin_products', 'admin_products.id = orders.product_id')
        ->findAll();

    return view('admin/admin_orders', $data);
}



}
