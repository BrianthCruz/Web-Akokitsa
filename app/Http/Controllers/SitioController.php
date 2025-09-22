<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Models\Producto;
use Illuminate\Http\Request;
use Session;
use mysql_xdevapi\Exception;

class SitioController extends Controller
{
    public function home(){
        return view('sitio.pages.home');
    }
    public function conocenos(){
        return view('sitio.pages.conocenos');
    }
    public function contactanos(){
        return view('sitio.pages.contactanos');
    }
    public function servicios(){
        return view('sitio.pages.servicios');
    }
    public function politicas(){
        return view('sitio.pages.politicas');
    }
    public function productos(){
        $data = Producto::all();
        return view('sitio.pages.productos',['producto'=>$data]);
    }
    public function registro(){
        return view('auth.register');
    }
    public function login(){
        return view('auth.login');
    }
    public function proyectos(){
        return view('sitio.pages.proyectos');
    }
    public function sendmessage(Request $request){

        if(trim($request['nombre']) != null && trim($request['email']) != null && trim($request['telefono']) != null
            && trim($request['mensaje']) != null) {
            try {
                $data = [
                    'nombre'=> trim($request['nombre']),
                    'email' => trim($request['email']),
                    'telefono' => trim($request['telefono']),
                    'mensaje' => trim($request['mensaje'])
                ];
                $mensaje=new Mensaje($data);
                $mensaje ->save();
                Session::flash('status', "Se ha agregado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('sitio.contactanos'));
            }
            catch (\Exception $e){
                Session::flash('status', "Se ha generado un error");
                Session::flash('status_type', 'danger');
                return redirect(route('sitio.contactanos'));
            }
        }
        else{
            Session::flash('status', "Faltan datos");
            Session::flash('status_type', 'warning');
            return redirect(route('sitio.contactanos'));
        }
    }
}

