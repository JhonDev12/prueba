<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
      public function index()
    {

        $user = User::all();
        return response()->json([
            'mensaje' => 'Listado de usuarios',
            'data'=> $user
        ]);
    }
}
