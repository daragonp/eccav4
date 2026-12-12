<?php

namespace App\Http\Controllers;

class RutasController extends Controller
{
    //
    public function objetivos(){

        return view ('objetivos');
    }

    public function privacy(){
        if (is_file(public_path('documents/ecca/EccaPTDPv1.pdf'))) {
            return view('privacy');
        }

        return view('legal.privacy-policy');
    }

    public function rights(){

        return view ('rights');
    }

    public function pqrs(){

        return view ('pqr');
    }

    public function data(){

        return view ('data');
    }

    public function mision(){

        return view ('mision');
    }

    public function meta(){

        return view ('meta');
    }

    public function declaracion(){

        return view ('declaracion');
    }

    public function mensajero(){

        return view ('mensajero');
    }

    public function lumbrera(){

        return view ('lumbrera');
    }

    public function ojos(){

        return view ('ojos');
    }

    public function herencia(){

        return view ('herencia');
    }
}
