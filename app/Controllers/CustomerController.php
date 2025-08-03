<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Admin\AdminProduct;
use App\Models\Customer;
use CodeIgniter\HTTP\ResponseInterface;

class CustomerController extends BaseController
{
    public function index()
    {
        //
    }

    public function register(){
        return view('register_page');
    }

    public function registerPost(){

        $customer_model=new Customer();

        $file=$this->request->getFile('image');
        if($file->isValid() && !$file->hasMoved()){
            $imageName = $file->getRandomName();
            $file->move('/uploads',$imageName);
        }

        $data = [
            'name'=>$this->request->getPost('name'),
            'age'=>$this->request->getPost('age'),
            'gender'=>$this->request->getPost('gender'),
            'email'=>$this->request->getPost('email'),
            'password'=>password_hash($this->request->getPost('password'),PASSWORD_DEFAULT),
            'image'=>$imageName,
        ];

        $customer_model->insert($data);
        return redirect()->to('/login')->with('success', 'Registration successful! Please login.');
    }

    public function login(){

     return view('login_form');

    }

   public function loginPost()
{
    $customer_model = new Customer();
    $customer = $customer_model->where('email', $this->request->getPost('email'))->first();
    $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');


    if ($customer && password_verify($password, $customer['password'])) {
        session()->set('customer_id',$customer['id']);
        session()->set('customer_email', $customer['email']);
        
        // Handle "Remember Me" functionality

 if ($remember) {
            $token = bin2hex(random_bytes(32)); // Secure random token

            // Save token to DB
            $customer_model->update($customer['id'], ['remember_token' => $token]);

            // Save cookie for 30 days
            setcookie("remember_token", $token, time() + (86400 * 30), "/", "", false, true); // HttpOnly = true
        }


        session()->set('customer_name', $customer['name']);
        return redirect()->to('/home'); // Redirect to /home route
    } else {
        return redirect()->back()->with('error', 'Invalid credentials');
    }
}


public function logout()
{
    $customer_model = new Customer();

    if (session()->has('customer_id')) {
        $customer_model->update(session('customer_id'), ['remember_token' => null]);
    }

    session()->destroy();

    setcookie("remember_token", "", time() - 3600, "/"); // Expire the cookie

    return redirect()->to('/login'); 
}


    public function home()
    {

        $Admin_Products = new AdminProduct();
        $all_products['products']=$Admin_Products->findAll();
        return view('home',$all_products);
}
}