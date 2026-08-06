<?php

namespace App\Controllers;

class Customer extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }
    public function create(): string
    {
        return view('welcome to customer create page');
    }
}
