<?php

namespace App\Controllers;

class Auth extends BaseController
{
     public function login()
{
    $email    = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $this->userModel->getUserByEmail($email);
    //Email not found
    if (!$user) {
        return redirect()->to('/')->with('error', 'Email Address Not Found');
    }
    // Password wrong
if (!password_verify($password, $user->password)) {
    return redirect()->to('/')->with('error', 'Wrong Password');
}
    // Status check (NEW)
    if ($user->status !== 'active') {
        return redirect()->to('/')->with('error', 'Your account is inactive. Contact to Admin.');
    }
    // Success
    session()->set([
        'user_id'   => $user->id,
        'fullname'  => $user->fullname,
        'email'     => $user->email,
        'role'      => $user->role,
        'status'    => $user->status,
        'logged_in' => true
    ]);

    return $this->view('pages/dashboard');
}
    public function logout()
    {
    session()->destroy(); 
        return redirect()->to('/');
    }
    public function registerPage()
    {
        return view('pages/registration');
    }
public function register()
{
    $name      = $this->request->getPost('name');
    $email     = $this->request->getPost('email');
    $password  = $this->request->getPost('password');
    $cpassword = $this->request->getPost('confirm_password');
    $txn_id    = $this->request->getPost('transaction_id');

    // Check existing user
    $user = $this->userModel->getUserByEmail($email);
    if ($user) {
        return redirect()->to('/registerPage')
            ->with('error', 'User already exists');
    }

    // Password match
    if ($password !== $cpassword) {
        return redirect()->to('/registerPage')
            ->with('error', 'Password & Confirm Password not match!');
    }

    // File upload
    $file = $this->request->getFile('payment_image');

    if (!$file->isValid()) {
        return redirect()->back()
            ->with('error', 'Invalid file upload');
    }

    // Validate file
    $allowedTypes = ['image/jpg', 'image/jpeg', 'image/png'];
    if (!in_array($file->getMimeType(), $allowedTypes)) {
        return redirect()->back()
            ->with('error', 'Only JPG, JPEG, PNG allowed');
    }

    // Rename file
    $newName = $file->getRandomName();
    $file->move('assets/payment/', $newName);

    // Save data
    $data = [
        'fullname'            => $name,
        'email'               => $email,
        'password'            => password_hash($password, PASSWORD_DEFAULT),
        'role'                => 'user',
        'status'              => 'pending'
    ];
    $user_id = $this->userModel->createuser($data);
    $this->userModel->paymentdata($user_id, $txn_id, $newName); 


    return redirect()->to('/')
        ->with('success', 'Registration successful! Wait for admin approval.');
}

}
