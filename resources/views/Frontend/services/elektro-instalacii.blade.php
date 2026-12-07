@extends('Frontend.services.index')

@section('SEO')
    <title>Машинна шпакловка – Цена на квадратен метър | Георгиев73</title>
    <meta name="description" content="Машинна шпакловка на стени и тавани в София.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@section('service-content')

    <h1>Машинна шпакловка</h1>

    <p>
        Предлагаме професионална машинна шпакловка
        на стени и тавани.
    </p>

    <img
        src="{{ asset('images/services/mashinna-shpaklovka.jpg') }}"
        class="img-responsive"
        alt="Машинна шпакловка"
    >

    <hr>

    <h2>Цени за машинна шпакловка</h2>

    {!! $service->pricing !!}

@endsection
