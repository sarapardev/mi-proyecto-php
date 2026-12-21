
@extends('landing.layouts.landing')

@section('title', 'Detalles del producto')

@section('content')

<div style="max-width: 750px; margin: 50px auto; padding: 35px; background: white; border-radius: 12px; box-shadow: 0 4px 18px rgba(0,0,0,0.08);">

    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 28px; color: #1f2937; margin-bottom: 10px;">
            Detalles del producto
        </h1>

        <p style="color: #6b7280; margin: 0;">
            Consulta toda la información del producto seleccionado.
        </p>
    </div>

    <div style="background: #eff6ff; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
        <span style="color: #2563eb; font-size: 13px; font-weight: bold;">
            PRODUCTO Nº {{ $product->id }}
        </span>

        <h2 style="margin: 8px 0 0; color: #1e3a8a;">
            {{ $product->name }}
        </h2>
    </div>

    <div style="display: grid; gap: 20px;">

        <div style="padding: 15px; border-bottom: 1px solid #e5e7eb;">
            <span style="display: block; color: #6b7280; font-size: 14px; margin-bottom: 7px;">
                Descripción
            </span>
            <strong style="color: #374151;">
                {{ $product->description }}
            </strong>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

            <div style="background: #f9fafb; padding: 20px; border-radius: 8px;">
                <span style="display: block; color: #6b7280; font-size: 14px; margin-bottom: 8px;">
                    Precio
                </span>
                <strong style="font-size: 23px; color: #15803d;">
                    {{ number_format($product->price, 2) }} €
                </strong>
            </div>

            <div style="background: #f9fafb; padding: 20px; border-radius: 8px;">
                <span style="display: block; color: #6b7280; font-size: 14px; margin-bottom: 8px;">
                    Stock disponible
                </span>
                <strong style="font-size: 23px; color: #2563eb;">
                    {{ $product->stock }} unidades
                </strong>
            </div>

        </div>

        <div style="padding: 15px; border-bottom: 1px solid #e5e7eb;">
            <span style="display: block; color: #6b7280; font-size: 14px; margin-bottom: 7px;">
                Fecha de creación
            </span>
            <strong style="color: #374151;">
                {{ $product->created_at->format('d/m/Y H:i') }}
            </strong>
        </div>

    </div>

    <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">

        <a href="{{ route('product.edit', $product->id) }}"
           style="background: #2563eb; color: white; text-decoration: none; padding: 13px 22px; border-radius: 7px; font-weight: 600;">
            Editar producto
        </a>

        <a href="{{ route('product.index') }}"
           style="background: #f3f4f6; color: #374151; text-decoration: none; padding: 13px 22px; border-radius: 7px; font-weight: 600;">
            Volver al listado
        </a>

    </div>

</div>

@endsection
