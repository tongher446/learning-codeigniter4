<?php

namespace App\Controllers;
use App\Models\EmployeeModel;
use CodeIgniter\RESTful\ResourceController;

class EmployeeController extends ResourceController{
    public function index(){
    $empData = new EmployeeModel();
    $employees = $empData->getEmployees();
    if($employees){ 
    return $this->respond($employees);
    } else{
        return $this->respond(["message" => "No employees found"], 404);
    }
}
}