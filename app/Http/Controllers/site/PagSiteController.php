<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PagSiteController extends Controller
{

 public function contato(){
        return view('site.hospedagem');
    }

    public function manutencao(){
        return view('site.hospedagem');
    }

    public function hospedagem(){
        return view('site.hospedagem');
    }


     public function sites(){
        return view('site.hospedagem');
    }

     public function produto_sites(){
        return view('site.hospedagem');
    }

     public function sobreEmpresa(){
        return view('site.hospedagem');
    }

     public function siteDinamico(){
        return view('site.hospedagem');
    }
}
