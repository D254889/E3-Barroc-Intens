@extends('layouts.dashboard')

@section('title', 'Inkoop Dashboard')

@section('navigation')
    <a href="#">Inkoop</a>
    <a href="#">Producten</a>
    <a href="#">Voorraad</a>
    <a href="#">Leveranciers</a>
@endsection

@section('content')

    <div class="dashboard-cards">

        <div class="card">
            <h3>Producten</h3>
        </div>

        <div class="card">
            <h3>Voorraad</h3>
        </div>

        <div class="card">
            <h3>Bestellingen</h3>
        </div>

        <div class="card">
            <h3>Leveranciers</h3>
        </div>

    </div>

    <div class="overview">
        <h2>Inkoopoverzicht</h2>

        <div class="empty-content"></div>
    </div>

@endsection