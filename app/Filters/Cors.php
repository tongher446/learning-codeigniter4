<?php

namespace App\Filters;

use Codeigniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Cors implements FilterInterface{

    public function before(RequestInterface $request, $arguments = null){
        header('Access-Control-Allow-Origin: *');
        header('Access-control-Allow-headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS'); 
        
        if($request->getMethod() === 'options'){
            exit(0);
        }

    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null){}
}