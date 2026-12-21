
@extends('landing.layouts.landing')

@section('title', 'Listado de productos')

@section('content')
<div style="max-width: 1100px; margin: 50px auto; padding: 30px;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin: 0 0 10px 0;">Listado de productos</h1>
            <p style="color: #777; margin: 0;">
                Consulta y administra los productos registrados.
            </p>
        </div>

        <a href="{{ route('product.create') }}"
           style="background: #2563eb; color: white; text-decoration: none; padding: 12px 20px; border-radius: 6px; font-weight: bold;">
            + Crear producto
        </a>
    </div>

    @if (session('success'))
        <div style="background: #e8f7ed; color: #176b36; padding: 15px; border-radius: 6px; margin-bottom: 25px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($products->isEmpty())
        <div style="background: #f5f5f5; padding: 35px; text-align: center; border-radius: 8px;">
            <h3 style="margin-top: 0;">No hay productos registrados</h3>
            <p style="color: #777;">Pulsa el botón para añadir tu primer producto.</p>
        </div>
    @else
        <div style="overflow-x: auto; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f1f5f9;">
                        <th style="padding: 16px;">ID</th>
                        <th style="padding: 16px;">Nombre</th>
                        <th style="padding: 16px;">Descripción</th>
                        <th style="padding: 16px;">Precio</th>
                        <th style="padding: 16px;">Stock</th>
                        <th style="padding: 16px;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $product)
                        <tr style="border-top: 1px solid #e5e7eb;">
                            <td style="padding: 16px;">{{ $product->id }}</td>
                            <td style="padding: 16px; font-weight: bold;">{{ $product->name }}</td>
                            <td style="padding: 16px;">{{ $product->description }}</td>
                            <td style="padding: 16px;">{{ number_format($product->price, 2) }} €</td>
                            <td style="padding: 16px;">{{ $product->stock }}</td>
                            <td style="padding: 16px; white-space: nowrap;">
                                <a href="{{ route('product.show', $product->id) }}"
                                   style="color: #2563eb; margin-right: 10px;">Ver</a>

                                <a href="{{ route('product.edit', $product->id) }}"
                                   style="color: #15803d; margin-right: 10px;">Editar</a>

                                <form action="{{ route('product.destroy', $product->id) }}"
                                      method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('¿Seguro que quieres eliminar este producto?')"
                                            style="background: none; border: none; color: #dc2626; cursor: pointer;">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
