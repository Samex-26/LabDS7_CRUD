@extends('layouts.app')

@section('template_title')
    {{ $product->description ?? __('Detalle del Producto') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title" style="font-weight: bold;">{{ __('Información del Producto') }}</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('products.index') }}"> {{ __('Volver al Listado') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                        <div class="form-group mb-3">
                            <label class="text-muted" style="display: block; font-size: 0.9rem;">Descripción</label>
                            <h4 style="color: #333;">{{ $product->description }}</h4>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted" style="display: block; font-size: 0.9rem;">Precio de Venta</label>
                                    <h5 class="text-success" style="font-weight: bold;">
                                        ${{ number_format($product->price, 2) }}
                                    </h5>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="text-muted" style="display: block; font-size: 0.9rem;">Cantidad en Inventario</label>
                                    <h5>{{ $product->stock }} unidades</h5>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection