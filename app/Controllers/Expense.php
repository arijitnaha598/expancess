<?php

namespace App\Controllers;

class Expense extends BaseController
{
     public function addexpense()
     {
        $data['categories'] = $this->expenseModel->categories(); 
        return $this->view('pages/addexpense', $data); 
     }
     public function saveexpense()
     {
		$user_id = session()->get('user_id');
        $data =[
		'user_id'=> $user_id,
        'title' => $this->request->getPost('title'),
        'amount'=> $this->request->getPost('amount'),
        'category_id'=> $this->request->getPost('category_id'),
        'expense_date'=> $this->request->getPost('expense_date'),
        'notes'=> $this->request->getPost('notes')
        ];
		
		$this->expenseModel->saveexpense($data);
		return redirect()->to('expense/addexpense')->with('success', 'Expense Added Successfully'); 
     }
}
