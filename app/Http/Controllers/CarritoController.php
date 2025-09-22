<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Validation\Rule;
use DB;
use Session;

class CarritoController extends Controller
{
    public function index(Request $request){
        $search = "";
        $limit = 6;
        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Producto::where('nombre', 'like',"%$search%")
                    ->orwhere('presentacion', 'like',"%$search%")->get();
            } else {
                $data = Producto::all();
            }
        } else {
            $data = Producto::all();
        }
        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.producto.index', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
    }
    public function show($id){
        $data = Producto::findOrFail($id);
        return view('admin.pages.carrito.show',['data'=>$data]);
    }
    public function add (Request $request){
        try {
            DB::beginTransaction();
            $producto = Producto::findOrFail($request['identpro']);
            $user = \Auth::user();
            //dd($user->persona->cliente);

            $data=[
                'cliente_id'=>$user->persona->cliente->id,
                'producto_id'=>$producto->id,
                'cantidad'=>$request['cantidad_compra'],
                'precioUnitario'=>$producto->precioPublico,
                'estatus'=>'Pendiente'
            ];

            $carrito= new Carrito($data);
            $carrito->save();

            $aux = $producto->cantidadDisponible - $request['cantidad_compra'];
            $dataproducto = [
                'cantidadDisponible'=> $aux
            ];
            $producto->update($dataproducto);

            DB::commit();
            Session::flash('status', "Se ha agregado el producto correctamente");
            Session::flash('status_type', 'success');
            return redirect(route('producto.index'));

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }

    }
    public function showdata(Request $request){

        $user = \Auth::user();
        $cliente = $user->persona->cliente->id;
//        dd($user->persona->cliente->id);


        $search = "";
        $limit = 5;
        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Producto::where('nombre', 'like',"%$search%")
                    ->orwhere('presentacion', 'like',"%$search%")->get();
            } else {
                $data = Carrito::where([['cliente_id', '=', $cliente],['estatus', '=', 'Pendiente']])->get();
            }
        } else {
            $data = Carrito::where([['cliente_id', '=', $cliente],['estatus', '=', 'Pendiente']])->get();
        }
        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.carrito.carrito', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
    }

    public function buy (Request $request){
        $request->validate([
            'num_card' => 'required|numeric|digits:16',
            'fechaVencimiento' => [
                'required',
                'regex:/^\d{2}\/\d{2}$/',
                'date_format:m/y',

                function ($attribute, $value, $fail) {
                    if (strlen($value) !== 5) {
                        $fail('El formato de la fecha de vencimiento es inválido.');
                        return;
                    }
                    if (substr_count($value, '/') !== 1) {
                        $fail('El formato de la fecha de vencimiento es inválido.');
                        return;
                    }

                    if (strpos($value, '/') === false) {
                        $fail('La fecha de vencimiento debe incluir una diagonal "/".');
                        return;
                    }

                    if (substr($value, 2, 1) !== '/') {
                        $fail('El formato de la fecha de vencimiento es inválido.');
                        return;
                    }
                    $fechaActual = now();
                    $fechaIngresada = \Carbon\Carbon::createFromFormat('m/y', $value);

                    if ($fechaIngresada->lessThanOrEqualTo($fechaActual)) {
                        $fail('La fecha de vencimiento es inválida.');
                    }
                    if ($fechaIngresada->format('m') < 1 || $fechaIngresada->format('m') > 12) {
                        $fail('El mes ingresado es inválido.');
                    }
                    if ($fechaIngresada->format('y') < 23) {
                        $fail('El año ingresado es inválido.');
                    }
                },
            ],
            'cvv' => 'required|numeric|digits:3',
        ]);

        $aux = json_decode($request['arrayId']);

        try {
            DB::beginTransaction();
            for($i=0; $i<count($aux); $i++){
                $item = Carrito::findOrFail($aux[$i]);
                $data = ['estatus'=>'Pagado'];
                $item->update($data);

            }
            DB::commit();
            Session::flash('status', "Su metodo de pago esta siendo ejecutado");
            Session::flash('status_type', 'success');
            return redirect(route('carrito.showdata'));

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }
    }


    public function cancel (Request $request){
        $aux = json_decode($request['identpro']);
        try {
            DB::beginTransaction();
                $item = Carrito::findOrFail($aux);
                $producto = Producto::findOrFail($item->producto_id);
                $cantidad_cancelada = $item->cantidad;
                $aux = $producto->cantidadDisponible + $cantidad_cancelada;

                $dataproducto = [
                    'cantidadDisponible' => $aux
                ];

                $producto->update($dataproducto);

                $data = ['estatus'=>'Cancelado'];
                $item->update($data);

            DB::commit();
            Session::flash('status', "Su pedido a sido cancelado");
            Session::flash('status_type', 'success');
            return redirect(route('carrito.showdata'));

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }
    }
    public function historial (Request $request){
        $search = "";
        $limit = 5;
        $persona = Auth::user();
        $personaId = $persona->persona_id;
        $cliente = Cliente::where('persona_id', $personaId)->get();
        $primerCliente = $cliente->first();
        $idCliente = $primerCliente->id;

        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){

                $data = Carrito::whereIn('estatus', ['pagado', 'cancelado'])
                    ->where('cliente_id', $idCliente)->get()
                    ->when(trim($search) != '', function ($query) use ($search) {
                        $query->where('nombre', 'like', "%$search%")
                            ->orWhere('presentacion', 'like', "%$search%");
                    })
                    ->get();
            } else {
                $data = Carrito::whereIn('estatus', ['pagado', 'cancelado'])
                ->where('cliente_id', $idCliente)->get();
            }
        } else {
            $data = Carrito::whereIn('estatus', ['pagado', 'cancelado'])
            ->where('cliente_id', $idCliente)->get();
        }

        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data), $perPage);

        return view('admin.pages.carrito.historial', ['data'=> $data, 'search' => $search, 'page' => $currentPage]);
    }

    public function ventas(Request $request)
    {
        $search = "";
        $limit = 5;
        $estatusFilter = $request->get('estatus');

        $query = Carrito::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            if (trim($search) != '') {
                $query->where(function ($q) use ($search) {
                    $q->where('nombre', 'like', "%$search%")
                        ->orWhere('presentacion', 'like', "%$search%");
                });
            }
        }

        if ($estatusFilter) {
            if ($estatusFilter == 'todos') {
                $query->whereIn('estatus', ['pagado', 'cancelado', 'pendiente']);
            } else {
                $query->where('estatus', $estatusFilter);
            }
        }

        $data = $query->get();

        $currentPage = LengthAwarePaginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data), $perPage);

        return view('admin.pages.carrito.ventas', [
            'data' => $data,
            'search' => $search,
            'page' => $currentPage,
            'estatusFilter' => $estatusFilter,
        ]);
    }
}
