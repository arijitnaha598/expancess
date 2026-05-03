<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
  public function getUserByEmail($email)
  {
    return $this->db->table('users')->where('email', $email)->get()->getRow();
  }
  public function createuser($data)
{
    // Email already exist check
    $existingUser = $this->db->table('users')->where('email', $data['email'])->get()->getRow();
    if ($existingUser) {
        // Email already exsist
        return false;
    }
    $this->db->table('users')->insert($data);
    return $this->db->insertID();
}
 public function paymentdata($user_id, $txn_id, $image)
    {
        // prevent duplicate txn
        $exists = $this->db->table('payment')
            ->where('transaction_number', $txn_id)
            ->get()
            ->getRow();

        if ($exists) {
            return false;
        }

        $data = [
            'user_id'            => $user_id,
            'transaction_number' => $txn_id,
            'payment_image'      => $image,
            'created_at'         => date('Y-m-d H:i:s')
        ];

        return $this->db->table('payment')->insert($data);
    }

}