<?php

namespace App\Http\Controllers;

use App\Models\User;

class BaseController extends Controller
{
    protected $user;

    public function __construct()
    {
        // Usuario cargado para cualquier controlador
        $this->user = User::with('profile')->find(2);

        // Compartirlo con todas las vistas que renderice este controlador
        view()->share('user', $this->user);
    }
}
