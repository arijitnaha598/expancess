<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function userapproval()
    {
        $data['userdata']= $this->adminModel->useralldata();
        return $this->view('pages/userapproval', $data);
    }
    public function approveuserforlogin($user_id)
    {
        $this->adminModel->approveuserforlogin($user_id); 
        return redirect()->to(base_url('admin/userapproval'))->with('success', 'User approved successfully');
    }
    public function userapprovereject($user_id)
    {
        $this->adminModel->rejectuserforlogin($user_id); 
        return redirect()->to(base_url('admin/userapproval'))->with('success', 'User Reject successfully');
    }

}