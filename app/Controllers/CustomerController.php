<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use CodeIgniter\RESTful\ResourceController;

class CustomerController extends ResourceController
{
    public function index()
    {
        try {
            $customerModel = new CustomerModel();
            // Fetch all customers from the database
            $customers = $customerModel->findAll();
    
            // Return the data automatically formatted as a JSON response
            return $this->respond($customers, 200);

        } catch(\Exception $e){
            return $this->respond($e->getMessage(),500);
        }
    }
    public function create(){

        $json = $this->request->getJSON(true);

        $name = $json['name']??null;
        $email = $json['email']??null;

        if(!$json){
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                 'message'=> 'No json data received'
                 ]);
        }
        $rules =[
            'name'=> 'required|min_length[3]',
            'email'=> 'required|valid_email',
        ];
        if(!$this->validateData($json,$rules)){
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => $this->validator->getErrors()
            ]);
        }
        return $this->response->setStatusCode(200)->setJSON([
            'status' => 'success',
            'message' => 'Customer created successfully',
            'name' => $name,
            'email' => $email,
        ]);
    }
    public function update($id = null)
    {
        // 1. Get incoming JSON payload from Axios
        $data = $this->request->getJSON(true);

        // If you sent form-data / x-www-form-urlencoded instead, use:
        // $data = $this->request->getRawInput();

        if (empty($data)) {
            return $this->fail('No data provided to update', 400);
        }

        // Convert empty strings to null for nullable date/timestamp columns to prevent DB errors
        if (isset($data['end_at']) && $data['end_at'] === '') {
            $data['end_at'] = null;
        }
        if (isset($data['created_at']) && $data['created_at'] === '') {
            $data['created_at'] = null;
        }

        $model = new CustomerModel();

        // Verify record exists first
        if (!$model->find($id)) {
            return $this->failNotFound("Customer with ID {$id} not found.");
        }

        if ($model->update($id, $data)) {
            return $this->respond([
                'status'  => 200,
                'message' => 'Customer updated successfully',
                'data'    => $data
            ]);
        }

        // Return validation/model errors if update failed
        return $this->fail($model->errors());
    }

}