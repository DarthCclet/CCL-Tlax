<?php

namespace App\Http\Controllers\authUser\juridico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeJuridicoController extends Controller
{
    public function index()
    {
        return view('AuthUser.pages.juridico.index');
    }
}
