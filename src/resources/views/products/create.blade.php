@extends('landing.layouts.landing')

@section('title', 'Crear producto')

@section('content')
<div class="container" style="max-width: 700px; margin: 40px auto; padding: 30px;">

    <h1 style="margin-bottom: 10px;">Crear nuevo producto</h1>
    <p style="color: #666; margin-bottom: 30px;">
        Rellena los siguientes campos para registrar un producto.
    </p>

    @if ($errors->any())
        <div style="background: #ffecec; color: #b00020; padding: 15px; margin-bottom: 25px; border-radius: 6px;">
            <strong>Hay algunos errores en el formulario:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 22px;">
            <label for="name" style="display: block; font-weight: bold; margin-bottom: 8px;">
                Nombre del producto
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Ej. Ordenador portátil"
                required
                style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;"
            >
        </div>

        <div style="margin-bottom: 22px;">
            <label for="description" style="display: block; font-weight: bold; margin-bottom: 8px;">
                Descripción
            </label>
            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Describe las características del producto..."
                required
                style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;"
            >{{ old('description') }}</textarea>
        </div>

        <div style="margin-bottom: 22px;">
            <label for="price" style="display: block; font-weight: bold; margin-bottom: 8px;">
                Precio (€)
            </label>
            <input
                type="number"
                id="price"
                name="price"
                step="0.01"
                min="0"
                value="{{ old('price') }}"
                placeholder="Ej. 499.99"
                required
                style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;"
            >
        </div>

        <div style="margin-bottom: 30px;">
            <label for="stock" style="display: block; font-weight: bold; margin-bottom: 8px;">
                Unidades disponibles (stock)
            </label>
            <input
                type="number"
                id="stock"
                name="stock"
                min="0"
                value="{{ old('stock') }}"
                placeholder="Ej. 25"
                required
                style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;"
            >
        </div>

        <div style="display: flex; gap: 12px; align-items: center;">
            <button
                type="submit"
                style="background: #2563eb; color: white; border: none; padding: 12px 22px; border-radius: 6px; cursor: pointer; font-weight: bold;"
            >
                Guardar producto
            </button>

            <a
                href="{{ route('product.index') }}"
                style="background: #e5e7eb; color: #333; text-decoration: none; padding: 12px 22px; border-radius: 6px;"
            >
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
