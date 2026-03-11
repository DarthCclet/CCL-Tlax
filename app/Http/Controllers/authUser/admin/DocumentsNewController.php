<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DocumentsNewController extends Controller
{
    public function index()
    {
        return view('AuthUser.pages.admin.documentNew');
    }
}
