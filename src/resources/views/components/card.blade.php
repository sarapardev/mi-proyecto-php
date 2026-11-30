@props(['city', 'image', 'price', 'days', 'description', 'url'])

<article class="city-card">
    <div class="city-image">
        <img src="{{ asset('assets/' . $image) }}" alt="Vista de {{ $city }}">
    </div>

    <div class="city-info">
        <span class="city-tag">DESTINO DESTACADO</span>
        <h2>{{ $city }}</h2>
        <p>{{ $description }}</p>

        <div class="city-details">
            <div>
                <span>Precio</span>
                <strong>{{ $price }}</strong>
            </div>
            <div>
                <span>Duración</span>
                <strong>{{ $days }} días</strong>
            </div>
        </div>

        <a class="card-button" href="{{ $url }}">Descubre {{ $city }}</a>
    </div>
</article>
