<?php

namespace App\Http\Controllers;

class ProfileController extends BaseController
{
    public function show()
    {
        // $this->user viene directamente desde BaseController
        return view('perfil', ['user' => $this->user]);
    }
}
