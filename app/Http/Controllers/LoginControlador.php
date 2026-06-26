<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginControlador extends Controller
{

public function create(){
    public function login(Request $request){
        $nombre => $data['nombre'];
        $email => $data['email'];
        $telefono => $data['telefono'];
        $password => bcrypt($data['password']);
        $rol => $data['rol'];  
        
    }


}
