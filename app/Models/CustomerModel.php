<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers'; // Change this to your actual table name if it's different
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'phone', 'appointment_date', 'contact_status','view_date', 'sale_status', 'land_deed_running_status','finish_date', 'note']; 
    protected $useTimestamps = true;
    public function getCustomers($id = null)
    {
        if ($id === null) {
            return $this->findAll();
        }
        return $this->asArray()->where(['id' => $id])->first();
    }
}