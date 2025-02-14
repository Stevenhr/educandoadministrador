<?php

Route::group(['prefix' => 'financiero', 'middleware' => 'auth'], function()
{
   
    Route::get('/gestion-de-conceptos', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@inicio',
        'as' => 'conceptos_gasto'
    ]);
    Route::get('/gestion-de-productos', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@inicioProducto',
        'as' => 'productos_gasto'
    ]);
    Route::get('/relacion-de-productos', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@inicioProductoRelacion',
        'as' => 'relacion_gasto'
    ]);
    Route::put('/save/{id}', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@actualizar',
        'as' => 'save_concepto_gasto'
    ]);
    Route::post('/create', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@crear',
        'as' => 'create_concepto_gasto'
    ]);
    Route::post('/create/producto', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@crearProducto',
        'as' => 'create_producto_gasto'
    ]);
    Route::post('/relacionar/productoVigencia', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@relacionarProducto',
        'as' => 'relacionar_producto_gasto'
    ]);
    Route::post('/obtenerTabla', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@data',
        'as' => 'obtener_tabla_conceptos'
    ]);
    Route::get('/obtenerGestionConceptos/{id}', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@editar',
        'as' => 'obtenergestionconceptos'
    ]);

    Route::get('/eliminarGestionConceptos/{id}', [
        'uses' => '\App\Modulos\Financiero\Controllers\ConceptosGastoController@eliminar',
        'as' => 'eliminargestionconceptos'
    ]);
    Route::get('/informe-presupuestal', [
        'uses' => '\App\Modulos\Financiero\Controllers\InformePresupuestalController@inicio',
        'as' => 'informe_presupuestal'
    ]);
    Route::get('/reporte-financiero', [
        'uses' => '\App\Modulos\Financiero\Controllers\ReporteFinancieroController@inicio',
        'as' => 'reporte_financiero'
    ]);
    Route::post('/busqueda-reporte', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@busqueda',
        'as' => 'busqueda_reporte'
    ]);

    Route::post('/obtenerTablaProductos', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@dataTablePro',
        'as' => 'obtenerTablaProductos'
    ]);

    Route::post('/obtenerTablaProductosRelacion', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@obtenerTablaProductosRelacion',
        'as' => 'obtenerTablaProductosRelacion'
    ]);

    Route::get('/eliminarProducto/{id}', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@eliminarProducto',
        'as' => 'eliminarProducto'
    ]);

    Route::get('/obtenerProducto/{id}', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@obtenerProducto',
        'as' => 'obtenerProducto'
    ]);

    Route::get('indexCierreContable', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@indexCierreContable',
        'as' => 'index-cierre-contable'
    ]);

    Route::get('indexCarteraGeneral', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@indexCarteraGeneral',
        'as' => 'index-cartera-general'
    ]);

    Route::get('/obtener-tabla-cierre', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@dataTable',
        'as' => 'obtener_tabla_cierre'
    ]);

    Route::post('/excel/reporte-cierre-contable', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@excel_cierre_countable',
        'as' => 'excel_cierre_countable'
    ]);

    Route::post('/excel/excel-cartera-general', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@excel_cartera_general',
        'as' => 'excel_cartera_general'
    ]);

    Route::get('index_Masivo_Sigoo', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@indexMasivoSigoo',
        'as' => 'index-Masivo-Sigoo'
    ]);

    Route::post('/excel/reporte-masivo-siigo', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@excelSiigo',
        'as' => 'excel_siigo'
    ]);

    Route::get('indexReporteGeneral', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@indexReporteGeneral',
        'as' => 'index-reporte-general'
    ]);

    Route::post('/excel/reporte-general-cont', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@excel_general',
        'as' => 'excel_general'
    ]);
    
    Route::post('/obtenerConceptoVigencia', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@obtenerProductoVigencia',
        'as' => 'api_conceptos_vigencia'
    ]);

    Route::post('/obtenerConceptoVigenciaSiigo', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@obtenerProductoVigenciaSiigo',
        'as' => 'api_conceptos_vigencia_siigo'
    ]);

    Route::post('/obtenerConceptoVigenciaUnif', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@obtenerProductoVigenciaUnif',
        'as' => 'api_conceptos_vigencia_unif'
    ]);

    Route::get('indexInventarioConcepto', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@indexInventarioConcepto',
        'as' => 'index-inventario-concepto'
    ]);

    Route::post('/create/inventario/concepto', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@crearInventarioConcepto',
        'as' => 'create_inventario_concepto'
    ]);

    Route::get('/obtener-tabla-productos', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ConceptosGastoController@dataTableInvConcep',
        'as' => 'obtener_tabla_inventario_concepto'
    ]);

    Route::post('/obtenerTablaCartera', [
        'uses' =>'\App\Modulos\Financiero\Controllers\ReporteFinancieroController@dataTableCartera',
        'as' => 'obtener_tabla_cartera'
    ]);

    // Gestor de facturación
    Route::group(['namespace' => '\Modulos\Financiero\Controllers', 'prefix' => 'factura' ], function (){
        
        Route::resource('/index', 'FacturaController');
        Route::post('servicio/busquedaEstudiante', [
            'uses' => 'FacturaController@busquedaEstudiante',
            'as' => 'busquedaEstudiante'
        ]);

        Route::post('servicio/datosFinancieroMatricula', [
            'uses' => 'FacturaController@datosFinancieroMatricula',
            'as' => 'datosFinancieroMatricula'
        ]);

        Route::post('servicio/datosFacturas', [
            'uses' => 'FacturaController@datosFacturas',
            'as' => 'datosFacturas'
        ]);

        Route::post('servicio/crearFactura', [
            'uses' => 'FacturaController@crearFactura',
            'as' => 'crearFactura'
        ]);

        Route::get('index-reporte-factura', [
            'uses' => 'FacturaController@reporteFactura',
            'as' => 'reporteFactura'
        ]);


        Route::get('pdf-factura/{id}', [
            'uses' => 'FacturaController@pdfFactura',
            'as' => 'pdfFactura'
        ]);

        Route::post('/obtenerTablaGenFacturas', [
            'uses' => 'FacturaController@tableFactura',
            'as' => 'obtener_tabla_gen_facturas'
        ]);

        
        Route::get('servicio/cambiar-estado-facturacion/{id}', [
            'uses' => 'FacturaController@cambiarEstadoFacturacion',
            'as' => 'cambiar_estado_facturacion'
        ]);

        Route::get('servicio/eliminar-facturacion/{id}', [
            'uses' => 'FacturaController@eliminarFacturacion',
            'as' => 'eliminar_facturacion'
        ]);

        Route::get('servicio/leerFacturacion', [
            'uses' => 'FacturaController@leerFacturacion',
            'as' => 'leer_facturacion'
        ]);

        //index gestor factura acudiente
        Route::get('index-gestor-factura', [
            'uses' => 'FacturaController@gestorFacturaA',
            'as' => 'gestorFacturaA'
        ]);

        Route::post('servicio/busquedaEstudianteAcu', [
            'uses' => 'FacturaController@busquedaEstudianteAcu',
            'as' => 'busquedaEstudianteAcu'
        ]);

        Route::post('servicio/busquedaValorProducto', [
            'uses' => 'FacturaController@busquedaValorProducto',
            'as' => 'get_valor_producto'
        ]);

    });

    //Pdf Factura

    Route::get('/pdf-facturacion', [
        'uses' => '\App\Modulos\Financiero\Controllers\InformePresupuestalController@index_pdf',
        'as' => 'pdf_facturacion'
    ]);

});
 
