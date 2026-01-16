<?php

namespace App\Modulos\Financiero;

use App\Modulos\Financiero\ConceptosGasto;
use App\Modulos\Financiero\ConceptosGastoInterface;
use App\Modulos\Financiero\ConceptosFacturas;
use Illuminate\Support\Facades\Cache;
use App\Modulos\Configuracion\Configuracion;
use Psy\Command\ListCommand\FunctionEnumerator;
use Yajra\DataTables\DataTables;
use App\Modulos\Estado\Estado;
use Carbon\Carbon;
use App\Modulos\Parametrizable\ParametroDetalles;
use App\Modulos\Financiero\Producto;
use App\Modulos\Financiero\ProductoValor;


class ConceptosGastoRepository implements ConceptosGastoInterface
{
	public function __construct(){}

	public function crear(array $data)
	{
		$conceptosGasto = new ConceptosGasto;
		return $this->procesar($conceptosGasto, $data);
	}

    public function crearProducto(array $data)
	{
		// return $this->procesarProducto(Estado::ACTIVO, null, $data);
        return $this->procesarProducto(null, $data);
	}

    public function relacionarProducto(array $data)
	{   
        return $this->procesarProductoRelacion($data);
	}

    public function dataTable(array $relaciones=[])
    {
	}

	public function actualizar(array $request, $id)
	{
        $conceptosGasto = ConceptosGasto::find($request['i_pk_id']);

		return $this->procesar($conceptosGasto, $request);
	}

    public function actualizarProducto(array $request, $id)
	{
        $conceptosGastoFind = Producto::find($request['i_pk_id']);
        
		return $this->procesarProducto($conceptosGastoFind, $request);
	}

    public function relacionarActulizarProducto(array $request, $id)
	{
        $conceptosGastoFind = Producto::find($request['i_pk_id']);
        
		return $this->procesarProductoRelacion($conceptosGastoFind, $request);
	}

	public function obtener($id, array $relaciones = [])
	{
        $conceptosGasto = ConceptosGasto::find($id);

		if (count($relaciones))
            $conceptosGasto->load($relaciones);

		return $conceptosGasto;
	}

	public function eliminar($id)
	{
        $conceptosGasto = ConceptosGasto::find($id);
		return $conceptosGasto->delete();
        
	}

	public function obtenerTodo(array $relaciones = [])
	{
        $conceptosGasto = ConceptosGasto::all();

		if (count($relaciones))
            $conceptosGasto->load($relaciones);

		return $conceptosGasto;
    }
    
    public function obtenerVigenciaGrado($grado,$vigencia, array $relaciones = [])
	{
        
        $conceptosGasto = ConceptosGasto::where('i_grado',$grado)
                          ->where('i_vigencia',Configuracion::get_vigencia($vigencia))
                          ->orWhere('i_grado', NULL)
                          ->where('i_estado',1)
                          ->get();
        
		if (count($relaciones))
            $conceptosGasto->load($relaciones);

		return $conceptosGasto;
	}

    public function obtenerVigenciaGradoFac($grado,$vigencia, array $relaciones = [])
	{
        /*$conceptosGasto = ConceptosGasto::where('i_grado',$grado)
                          ->where('i_vigencia',$vigencia)
                          ->orWhere('i_grado', NULL)
                          ->orWhere('i_grado', 1)
                          ->where('i_estado',1)
                          ->get();*/
        $conceptosGasto = ConceptosGasto::where('i_vigencia', $vigencia)
            ->where('i_estado', 1)
            ->where(function ($query) use ($grado) {
                $query->where('i_grado', $grado)
                    ->orWhereNull('i_grado')
                    ->orWhere('i_grado', 1);
            })
            ->get();
        
		if (count($relaciones))
            $conceptosGasto->load($relaciones);

		return $conceptosGasto;
	}

	private function procesar($conceptosGasto, $request)
	{
        
        $request['i_valor']=intval($request['i_valor']);
        $request['i_dias_descuento']=($request['i_dias_descuento']>0) ? intval($request['i_dias_descuento'])+1 : 0;
        $request['i_descuento']=($request['i_descuento']>0)  ? $request['i_descuento'] : 0;
        $request['i_estado']=(isset($request['i_estado']) ? 1 : 0);
        $request['i_grado']=intval($request['i_fk_id_grado']);

        if($request['i_descuento']>0){
            $request['i_valor_descuento']=(intval($request['i_valor'])-(intval($request['i_valor'])*(($request['i_descuento'])/100)));
            $request['i_valor_descuento']=intval($request['i_valor_descuento']);
         
        }else{
            $request['i_valor_descuento'] =$request['i_valor'];
        }
        if($request['i_pk_id'] === '0'){

             $enviar=collect($request)->except(['i_pk_id','_token'])->toArray();
           $conceptosGasto= ConceptosGasto::Create($enviar);


        }else{
             $enviar=collect($request)->except(['_token'])->toArray();
           $conceptosGasto= ConceptosGasto::findOrFail($request['i_pk_id'])->update($enviar);
          
        }

        return $conceptosGasto;
	}

    // private function procesarProducto($conceptosGastoNew, $conceptoGastoFind, $request){
        
    //     if($conceptosGastoNew === Estado::ACTIVO){

    //         if ($request['i_fk_id_grado']) {
    //             foreach ($request['i_fk_id_grado'] as $key => $grado) {
    //                 $conceptoGasto = new ConceptosGasto;
    //                 $conceptoGasto->vc_concepto = $request['vc_producto'];
    //                 $conceptoGasto->i_grado = $grado;
    //                 $conceptoGasto->i_valor = trim(str_replace([',','.'], '', $request['i_valor_full']));;
    //                 $conceptoGasto->i_valor_descuento = trim(str_replace([',','.'], '', $request['i_valor']));
    //                 $conceptoGasto->i_vigencia = $request['i_vigencia'];
    //                 $conceptoGasto->i_fk_id_user = auth()->user()->id;
    //                 $conceptoGasto->i_estado = Estado::ACTIVO;
    //                 $conceptoGasto->i_fk_id_tipo = Estado::TIPO_TARIFA;
                    
    //                 $conceptoGasto->save();
    //             }

    //             if ($conceptoGasto->i_pk_id != 0) {
    //                 $mensajes = [
    //                     'message'=>'Exito en la operacion',
    //                     'title'=>'Datos creados correctamente',
    //                     'type'=>'success'
    //                 ];
      
    //                 return $mensajes;
                  
    //             }else{
    //                 $mensajes = [
    //                     'message'=>'Ocurrio un problema al crear los datos ',
    //                     'title'=>'Lo sentimos',
    //                     'type'=>'error'
    //                 ];
                    
    //                 return $mensajes;
                 
    //             }
    //         }

    //     }else {

    //         if ($conceptoGastoFind != null) {

    //             try {

    //                 $conceptoGastoFind->vc_concepto = $request['vc_producto'];
    //                 $conceptoGastoFind->i_grado = $request['i_fk_id_grado'][0];
    //                 $conceptoGastoFind->i_valor = trim(str_replace([',','.'], '', $request['i_valor_full']));;
    //                 $conceptoGastoFind->i_valor_descuento = trim(str_replace([',','.'], '', $request['i_valor']));
    //                 $conceptoGastoFind->i_vigencia = $request['i_vigencia'];
    //                 $conceptoGastoFind->i_fk_id_user = auth()->user()->id;
    //                 $conceptoGastoFind->i_estado = Estado::ACTIVO;
    //                 $conceptoGastoFind->i_fk_id_tipo = Estado::TIPO_TARIFA;
                    
    //                 $conceptoGastoFind->save();

    //                 $mensajes = [
    //                     'message'=>'Exito en la operacion',
    //                     'title'=>'Datos creados correctamente',
    //                     'type'=>'success'
    //                 ];
      
    //                 return $mensajes;

    //             } catch (Exception $e) {

    //                 $mensajes = [
    //                     'message'=>'Ocurrio un problema al crear los datos ',
    //                     'title'=>'Lo sentimos',
    //                     'type'=>'error'
    //                 ];
                    
    //                 return $mensajes;
                    
    //             }
                
                

    //         }

    //     }
       
    // }

    private function procesarProducto($conceptoGastoFind, $request){
        
        if($conceptoGastoFind == null){

            $existeProducto = Producto::whereRaw("unaccent(vc_concepto) ILIKE unaccent(?)", [$request['vc_producto']])->first();

            if($existeProducto == null){

                $productoGasto = new Producto;
                $productoGasto->vc_concepto = $request['vc_producto'];
                $productoGasto->i_fk_id_tipo = $request['i_fk_id_tipo'];
                $productoGasto->i_estado = Estado::ACTIVO;
                $productoGasto->save();

                $mensajes = [
                    'message'=>'Exito en la operacion',
                    'title'=>'Datos creados correctamente',
                    'type'=>'success'
                ];
    
                return $mensajes;

            }else{

                $mensajes = [
                    'message'=>'El producto que intenta crear ya se encuentra creado ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                ];
                
                return $mensajes;

            }
             
        }else{

            try {
                
                $conceptoGastoFind->vc_concepto = $request['vc_producto'];
                $conceptoGastoFind->i_fk_id_tipo = $request['i_fk_id_tipo'];
                
                $conceptoGastoFind->save();

                $mensajes = [
                    'message'=>'Exito en la operacion',
                    'title'=>'Datos creados correctamente',
                    'type'=>'success'
                ];

                return $mensajes;

            } catch (Exception $e) {

                $mensajes = [
                    'message'=>'Ocurrio un problema al crear los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                ];
                
                return $mensajes;
                
            }
        }

    }

    private function procesarProductoRelacion ($request){

    }

    public function obtenerTabla($request){

         $conceptos = ConceptosGasto::where('i_fk_id_user',$request->i_fk_id_user)->with(['tipo', 'vigencia'])->get();

        return Datatables::of($conceptos->sortBy('i_pk_id'))
            ->addColumn('i_pk_id', function ($row) {
                return $row->i_pk_id;
            })
            ->addColumn('vc_concepto', function ($row) {
                return $row->vc_concepto;
            })
            ->addColumn('vc_parametro_detalle', function ($row) {
                return isset($row->i_fk_id_tipo) ? $row->tipo->vc_parametro_detalle : '';
            })
            ->addColumn('vc_parametro_detalle_grado', function ($row) {
                return isset($row->i_grado) ? $row->grado->vc_parametro_detalle : '';
            })
            ->addColumn('i_valor', function ($row) {
                return number_format($row->i_valor);
            })
            ->addColumn('i_descuento', function ($row) {
                return $row->i_descuento.'%';
            })
            ->addColumn('i_valor_descuento', function ($row) {
                return number_format($row->i_valor_descuento);
            })
            ->addColumn('i_dias_descuento', function ($row) {
                return $row->i_dias_descuento;
            })
            ->addColumn('vc_parametro_detalle_2', function ($row) {
                return isset($row->vigencia) ? $row->vigencia->vc_parametro_detalle : '';
            })
            ->addColumn('editar', function ($row) {
                $acciones = '
                 <a class="edit-modal btn btn-info fa fa-pencil" href="'.url('/financiero/obtenerGestionConceptos/'.$row->i_pk_id) .'"></a>';
                return $acciones;
            })
            ->addColumn('eliminar', function ($row) {
                $acciones = '
                <a role="button" href="" data-gram="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash"  title="Eliminar" data-toggle="modal" data-target="#eliminar_concepto" ></a>';
                return $acciones;
            })
             ->addColumn('i_estado', function ($row) {
                $estado='';
                if($row->i_estado === 1){
                     $estado='<span class="label label-success">Activo</span>';
                   

                }else{
                   $estado='<span class="label label-danger">Inactivo</span>'; 

                }
                return $estado;
            })->rawColumns(['i_estado','editar', 'eliminar'])->make(true);
    }

    // public function dataTablePro($data){
        
    //     // $date = Carbon::now();
	// 	// $dateAnio = $date->year + 1 ;
	// 	// $vigencia = ParametroDetalles::where('vc_parametro_detalle',$dateAnio)->first();
    //     $vigencia = $data['idVigencia'];
    //     $conceptos = ConceptosGasto::where('i_vigencia', $vigencia)->where('i_grado', $data['idGrado'])->with(['usuario', 'vigencia', 'grado'])->get();
        
    //     return Datatables::of($conceptos->sortBy('i_pk_id'))
    //        ->addColumn('id', function ($row) {
    //            return $row->i_pk_id;
    //        })
    //        ->addColumn('producto', function ($row) {
    //            return $row->vc_concepto;
    //        })
    //        ->addColumn('grado', function ($row) {
    //             return $row->grado->vc_parametro_detalle;
    //        })
    //        ->addColumn('valorFull', function ($row) {
    //            return number_format($row->i_valor);
    //        })
    //        ->addColumn('valor', function ($row) {
    //            return number_format($row->i_valor_descuento);
    //        })
    //        ->addColumn('usuario', function ($row) {
    //            return $row->usuario->full_name;
    //        })
    //        ->addColumn('vigencia', function ($row) {
    //            return $row->vigencia->vc_parametro_detalle;
    //        })
    //        ->addColumn('acciones', function ($row) {
    //         $acciones ='
    //         <a role="button" href="" data-gram="' . $row->i_pk_id . '" data-vigencia="' . $row->i_vigencia . '" data-grado="' . $row->i_grado . '" class="edit btn btn-info fa fa-pencil" title="Asignar" data-toggle="modal" data-target="#editarProducto"></a>
    //         <a role="button" href="" data-gram="' . $row->i_pk_id . '" data-vigencia="' . $row->i_vigencia . '" data-grado="' . $row->i_grado . '" class="delete btn btn-danger fa fa-trash" title="Eliminar" data-toggle="modal" data-target="#eliminarProducto"></a>
    //         ';
    //             return $acciones;
    //         })->rawColumns(['acciones'])->make(true);
    // }

    public function dataTablePro($data){
        
        // $vigencia = $data['idVigencia'];
        // $grado = $data['idGrado'];

        // $productosValor = ProductoValor::where('i_fk_vigencia', $vigencia)
        // ->where(function ($query) use ($grado) {
        //     $query->where('i_fk_grado', $grado)
        //         ->orWhereNull('i_fk_grado'); // Productos sin grado específico (para todos los cursos)
        // })
        // ->with(['producto', 'vigencia', 'grado', 'talla'])
        // ->get();

        $productos = Producto::where('i_estado', Estado::ACTIVO)->WhereNull('deleted_at')->with('tipo')->get();
        
        return Datatables::of($productos->sortBy('i_pk_id'))
            ->addColumn('id', function ($row) {
                return $row->i_pk_id;
            })
            ->addColumn('producto', function ($row) {
                return $row->vc_concepto;
            })
            ->addColumn('tipo', function ($row) {
                return $row->tipo->vc_parametro_detalle;
            })
            // ->addColumn('grado', function ($row) {
            //     return $row->grado ? $row->grado->vc_parametro_detalle : 'Todos';
            // })
            // ->addColumn('valorFull', function ($row) {
            //     return number_format($row->i_valor_full, 2, ',', '.');
            // })
            // ->addColumn('valor', function ($row) {
            //     return number_format($row->i_valor, 2, ',', '.');
            // })
            // ->addColumn('vigencia', function ($row) {
            //     return $row->vigencia ? $row->vigencia->vc_parametro_detalle : 'N/A';
            // })
            // ->addColumn('talla', function ($row) {
            //     return $row->talla ? $row->talla->vc_parametro_detalle : 'N/A';
            // })
            ->addColumn('acciones', function ($row) {
                return '
                    <a role="button" href="" data-id="' . $row->i_pk_id . '" data-concepto="' . $row->vc_concepto . '" data-tipo="' . $row->i_fk_id_tipo . '" class="edit btn btn-info fa fa-pencil" title="Editar" data-toggle="modal" data-target="#editarProducto"></a>
                    <a role="button" href="" data-id="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash" title="Eliminar" data-toggle="modal" data-target="#eliminarProducto"></a>
                ';
        })->rawColumns(['acciones'])->make(true);

    }

    public function obtenerTablaProductosRelacion($data){
        
        $vigencia = $data['idVigencia'];
        $grado = $data['idGrado'];

        $productosValor = ProductoValor::where('i_fk_vigencia', $vigencia)
        ->where(function ($query) use ($grado) {
            $query->where('i_fk_grado', $grado)
                ->orWhereNull('i_fk_grado'); 
        })
        ->with(['producto', 'vigencia', 'grado', 'talla'])
        ->get();
        
        return Datatables::of($productosValor->sortBy('i_pk_id'))
            ->addColumn('id', function ($row) {
                return $row->i_pk_id;
            })
            ->addColumn('producto', function ($row) {
                return ($row->producto != null) ? $row->producto->vc_concepto : 'Sin Producto';
            })
            ->addColumn('talla', function ($row) {
                return $row->talla ? $row->talla->vc_parametro_detalle : 'No Aplica';
            })
            ->addColumn('grado', function ($row) {
                return $row->grado ? $row->grado->vc_parametro_detalle : 'General';
            })
            ->addColumn('valorfull', function ($row) {
                return number_format($row->i_valor_full, 2, ',', '.');
            })
            ->addColumn('valor', function ($row) {
                return number_format($row->i_valor, 2, ',', '.');
            })
            ->addColumn('vigencia', function ($row) {
                return $row->vigencia ? $row->vigencia->vc_parametro_detalle : 'No Aplica';
            })
            ->addColumn('acciones', function ($row) {
                return '
                    <a role="button" href="" data-id="' . $row->i_pk_id . '" data-concepto="' . $row->vc_concepto . '" data-tipo="' . $row->i_fk_id_tipo . '" class="edit btn btn-info fa fa-pencil" title="Editar" data-toggle="modal" data-target="#editarProducto"></a>
                    <a role="button" href="" data-id="' . $row->i_pk_id . '" class="delete btn btn-danger fa fa-trash" title="Eliminar" data-toggle="modal" data-target="#eliminarProducto"></a>
                ';
        })->rawColumns(['acciones'])->make(true);

    }

   public function obtenerConcepto($data)
	{
        
        $conceptosGasto = ConceptosGasto::find($data['idProducto']);
        
        if ($data['idModo'] == Configuracion::CON_DESCUENTO) {
            $valor = $conceptosGasto->i_valor_descuento;
        }else if ($data['idModo'] == Configuracion::SIN_DESCUENTO) {
            $valor = $conceptosGasto->i_valor;
        }else{
            $valor = "false";
        }
        
		return $valor;

	}

    public function eliminarProducto($id){
        
		$producto = Producto::find($id);
            if ($producto->delete()) {
                $mensajes = [
                    'message'=>'Exito en la operacion',
                    'title'=>'Datos eliminados correctamente',
                    'type'=>'success'
                ];

                return $mensajes;
            
            }else{
                $mensajes = [
                    'message'=>'Ocurrio un problema al eliminar los datos ',
                    'title'=>'Lo sentimos',
                    'type'=>'error'
                ];

                return $mensajes;
            }
	}

    public function obtenerProducto($id){
		return $producto = Producto::find($id);
	}

    public function obtenerProductoVigencia($vigencia){
        
        $producto = ConceptosGasto::where('i_vigencia',Configuracion::get_vigencia($vigencia))->where('i_estado', Estado::ACTIVO)->where('deleted_at', null)->get();
        $select = [];

        if (!empty($producto)) {
            foreach ($producto as $registro) {
				$select[] = [
                    'id'    => $registro->vc_concepto,
                    'text'  => $registro->vc_concepto
				];
			}
			$result = array_unique($select, SORT_REGULAR);
		}
    
        return $result;
    }

    public function obtenerProductoVigenciaSiigo($vigencia){
        $producto = ConceptosGasto::where('i_vigencia',Configuracion::get_vigencia($vigencia))->where('i_estado', Estado::ACTIVO)->where('i_reporte', Estado::ACTIVO)->where('deleted_at', null)->get();

        $select = [];

        if (!empty($producto)) {
            foreach ($producto as $registro) {
				$select[] = [
                    'id'    => $registro->vc_concepto,
                    'text'  => $registro->vc_concepto
				];		
			}
			$result = array_unique($select, SORT_REGULAR);
		}
    
        return $result;
    }

    public function obtenerProductoVigenciaUnif($vigencia){
        $producto = ConceptosGasto::where('i_vigencia',Configuracion::get_vigencia($vigencia))
        ->where('i_estado', Estado::ACTIVO)
        ->where('i_uniforme', Estado::ACTIVO)
        ->where('deleted_at', null)
        ->get();

        $select = [];

        if (!empty($producto)) {
            foreach ($producto as $registro) {
				$select[] = [
                    'id'    => $registro->i_pk_id,
                    'text'  => $registro->vc_concepto
				];		
			}
			$result = array_unique($select, SORT_REGULAR);
		}
    
        return $result;
    }

    public function obtenerConceptos($vigencia){

        $productos = ConceptosGasto::where('i_vigencia',Configuracion::get_vigencia($vigencia))->where('i_estado', Estado::ACTIVO)->where('deleted_at', null)->get();
        $arrayProductos = [];
        if (!empty($productos)) {
        
            foreach ($productos as $producto) {
				array_push($arrayProductos, $producto->vc_concepto);
			}
			$arrayProductos = array_unique($arrayProductos, SORT_REGULAR);
		}
        
        return $arrayProductos;

    }

    public function crearInventarioConcepto ($data){

        $inventarioConcepto = new InventarioConcepto;

        $inventarioConcepto->i_fk_id_concepto = $data['concepto'];
        $inventarioConcepto->i_cantidad = $data['i_cantidad'];
        $inventarioConcepto->save();

        if ($inventarioConcepto->i_pk_id != 0) {

            $mensajes = [
                'message'=>'Exito en la operacion',
                'title'=>'Datos creados correctamente',
                'type'=>'success'
            ];

            return $mensajes;
            
        }else{
            $mensajes = [
                'message'=>'Ocurrio un problema al crear los datos ',
                'title'=>'Lo sentimos',
                'type'=>'error'
            ];
            
            return $mensajes;
            
        }
        
    }

    public function dataTableInvConcep(){
        
        $inventarioConcepto = InventarioConcepto::with('conceptoGasto')->whereNull('deleted_at')->get();
        
        return Datatables::of($inventarioConcepto->sortBy('i_pk_id'))
           ->addColumn('id', function ($row) {
               return $row->i_pk_id;
           })
           ->addColumn('concepto', function ($row) {
               return $row->conceptoGasto->vc_concepto;
           })
           ->addColumn('cantidad', function ($row) {
                return $row->i_cantidad;
           })
           ->addColumn('vendido', function ($row) {
                return $row->i_cantidad_vendido;
           })
           ->addColumn('saldo', function ($row) {
                return $row->i_cantidad_saldo;
           })
           ->addColumn('vigencia', function ($row) {
               return Configuracion::get_anio_vigencia($row->conceptoGasto->i_vigencia);;
           })
           ->addColumn('acciones', function ($row) {
            $acciones ='
            <a role="button" href="" data-gram="' . $row->i_pk_id . '" data-vigencia="' . $row->conceptoGasto->i_vigencia .'" class="edit btn btn-info fa fa-pencil" title="Asignar" data-toggle="modal" data-target="#editarInvConcep"></a>
            <a role="button" href="" data-gram="' . $row->i_pk_id . '" data-vigencia="' . $row->conceptoGasto->i_vigencia .'" class="delete btn btn-danger fa fa-trash" title="Eliminar" data-toggle="modal" data-target="#eliminarInvCocep"></a>
            ';
                return $acciones;
            })->rawColumns(['acciones'])->make(true);
    }

}
