<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DocumentsListController extends Controller
{
    public function index()
    {
        return view('AuthUser.pages.admin.documentList');
    }
}
