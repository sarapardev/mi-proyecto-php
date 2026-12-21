@extends('landing.layouts.landing')

@section('title', 'Editar producto')

@section('content')

<div style="max-width: 750px; margin: 50px auto; padding: 35px; background: #fff; border-radius: 12px; box-shadow: 0 4px 18px rgba(0,0,0,0.08);">

    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 28px; margin-bottom: 10px; color: #1f2937;">
            Editar producto
        </h1>

        <p style="color: #6b7280; margin: 0;">
            Modifica los datos del producto y guarda los cambios.
        </p>

        <div style="margin-top: 15px; padding: 12px 15px; background: #eff6ff; border-radius: 7px; color: #1d4ed8;">
            Editando el producto: <strong>{{ $product->name }}</strong>
        </div>
    </div>

    @if ($errors->any())
        <div style="background: #fef2f2; color: #b91c1c; padding: 15px; border-radius: 7px; margin-bottom: 25px;">
            <strong>Revisa los siguientes errores:</strong>
            <ul style="margin-bottom: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 25px;">
            <label for="name" style="display: block; font-weight: 600; margin-bottom: 9px; color: #374151;">
                Nombre del producto
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $product->name) }}"
                required
                style="width: 100%; box-sizing: border-box; padding: 13px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 15px;"
            >
        </div>

        <div style="margin-bottom: 25px;">
            <label for="description" style="display: block; font-weight: 600; margin-bottom: 9px; color: #374151;">
                Descripción
            </label>

            <textarea
                id="description"
                name="description"
                rows="5"
                required
                style="width: 100%; box-sizing: border-box; padding: 13px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 15px; resize: vertical;"
            >{{ old('description', $product->description) }}</textarea>
        </div>

        <div style="display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">

            <div style="flex: 1; min-width: 180px;">
                <label for="price" style="display: block; font-weight: 600; margin-bottom: 9px; color: #374151;">
                    Precio (€)
                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    step="0.01"
                    min="0"
                    value="{{ old('price', $product->price) }}"
                    required
                    style="width: 100%; box-sizing: border-box; padding: 13px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 15px;"
                >
            </div>

            <div style="flex: 1; min-width: 180px;">
                <label for="stock" style="display: block; font-weight: 600; margin-bottom: 9px; color: #374151;">
                    Stock disponible
                </label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    value="{{ old('stock', $product->stock) }}"
                    required
                    style="width: 100%; box-sizing: border-box; padding: 13px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 15px;"
                >
            </div>

        </div>

        <div style="display: flex; gap: 12px; flex-wrap: wrap; padding-top: 20px; border-top: 1px solid #e5e7eb;">

            <button
                type="submit"
                style="background: #2563eb; color: white; border: none; padding: 13px 24px; border-radius: 7px; font-weight: 600; cursor: pointer; font-size: 15px;"
            >
                Guardar cambios
            </button>

            <a
                href="{{ route('product.index') }}"
                style="background: #f3f4f6; color: #374151; text-decoration: none; padding: 13px 24px; border-radius: 7px; font-weight: 600;"
            >
                Cancelar
            </a>

        </div>
    </form>

</div>

@endsection
