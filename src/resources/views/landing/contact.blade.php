
@extends('landing.layouts.landing')

@section('title', 'Contacto | Empresa de Sara')

@section('header')
    <div class="hero">
        <div class="hero-content">
            <span class="hero-subtitle">ESTAMOS A TU DISPOSICIÓN</span>
            <h1>Contacto</h1>
            <div class="gold-line"></div>
            <a href="#contacto" class="hero-button">VER DATOS DE CONTACTO</a>
        </div>
    </div>
@endsection

@section('content')

<section class="office-section">
    <div class="section-heading">
        <span class="small-title">NUESTRO ESPACIO</span>
        <h2>Bienvenido, mira mi oficina</h2>
        <div class="gold-line"></div>
    </div>

    <div class="office-image">
        <img src="{{ asset('assets/oficina.jpeg') }}" alt="Nuestra oficina">
    </div>
</section>

<section class="contact-section" id="contacto">

    <div class="section-heading">
        <span class="small-title">ESTAMOS A TU DISPOSICIÓN</span>
        <h2>Datos de contacto</h2>
        <div class="gold-line"></div>
    </div>

    <div class="contact-container">
        <div class="contact-info">
            <div class="contact-item">
                <h3>Teléfono</h3>
                <a href="tel:+34961234567">+34 961 234 567</a>
            </div>

            <div class="contact-item">
                <h3>Email</h3>
                <a href="mailto:info@miempresa.com">info@miempresa.com</a>
            </div>

            <div class="contact-item">
                <h3>Dirección</h3>
                <p>Calle Colón 10, Valencia, España</p>
            </div>
        </div>

        <div class="contact-map">
            <img src="{{ asset('assets/mapa-valencia.jpg') }}" alt="Mapa de ubicación en Valencia">
        </div>
    </div>

</section>

@endsection
