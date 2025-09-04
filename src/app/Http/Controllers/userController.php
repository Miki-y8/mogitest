<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\admin;

class userController extends Controller
{
    public function index()
    {
    return view('general/attendance_list');
    }


}