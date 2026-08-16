<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model{
    protected $table ="employees";
    protected $primaryKey = 'id';
    protected $allowedFields = ['id','name','phone','position','hire_date'];
    protected $useTimestamps = true;

    public function getEmployees(){
      return $this->select('*')->where('position', 'ພະນັກງານຂາຍ')->orderBy('name', 'ASC')->findAll();
    }
}