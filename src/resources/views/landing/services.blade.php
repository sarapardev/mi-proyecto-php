@extends('landing.layouts.landing')
@section('title', 'Servicios')
@section('header')
    <h1 class="page-title">Nuestros destinos</h1>
@endsection
@section('content')
    <section class="services-section" aria-labelledby="destinos-heading">
        <div class="section-heading">
            <span class="section-tag">VIAJES A TU MEDIDA</span>
            <h2 id="destinos-heading">Elige tu próximo destino</h2>
            <p>Descubre nuestras propuestas para conocer algunas de las ciudades más interesantes de España.</p>
        </div>

        <div class="cities-grid">
            <x-card
                city="Valencia"
                image="valencia.jpeg"
                price="Desde 299 €"
                days="3"
                description="Disfruta de la Ciudad de las Artes y las Ciencias, sus playas y su gastronomía."
                url="https://www.visitvalencia.com/"
            />

            <x-card
                city="Madrid"
                image="madrid.jpeg"
                price="Desde 349 €"
                days="4"
                description="Explora sus museos, parques y barrios llenos de vida."
                url="https://www.esmadrid.com/"
            />

            <x-card
                city="Barcelona"
                image="barcelona.jpg"
                price="Desde 399 €"
                days="4"
                description="Conoce la arquitectura modernista, el centro histórico y el paseo marítimo."
                url="https://www.barcelonaturisme.com/"
            />
        </div>
    </section>
@endsection