<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class HomeController extends BaseController
{
    public function Deshboard()
    {
        //
        return view('backend/layouts/main');
    } //end

    public function Admin_Login()
    {
        //
        return view('backend/auth/login');
    }
}
