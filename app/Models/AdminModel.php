<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
   public function useralldata()
   {
    return $this->db->table('users')->select('users.*, payment.*')
    ->join('payment', 'payment.user_id = users.id')
    ->where('users.role', 'user')->orderBy('users.id', 'DESC')->get()->getResultArray();
   }
   public function approveuserforlogin($user_id)
   {
    return $this->db->table('users')->where('id', $user_id)
    ->update([
        'status' => 'active'
    ]); 
   }
   public function rejectuserforlogin($user_id)
   {
    return $this->db->table('users')->where('id', $user_id)
    ->update([
        'status' => 'reject'
    ]); 
   }
   
}