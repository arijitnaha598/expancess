<?php

namespace App\Models;

use CodeIgniter\Model;

class ExpenseModel extends Model
{
    public function categories()
    {
        return $this->db->table('categories')->get()->getResultArray();
    }
	public function saveexpense($data)
	{
		return $this->db->table('expenses')->insert($data); 
	}
}