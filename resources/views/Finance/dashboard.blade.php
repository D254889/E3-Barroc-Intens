@extends('layouts.dashboard')

@section('title', 'Finance Dashboard')

@section('navigation')
    <a href="#">Facturen</a>
    <a href="#">Betalingen</a>
    <a href="#">Klanten</a>
@endsection

@section('content')

    <div class="dashboard-cards">

        <div class="card">
            <h3>Openstaande facturen</h3>
        </div>

        <div class="card">
            <h3>Betaalde facturen</h3>
        </div>

        <div class="card">
            <h3>Totale omzet</h3>
        </div>

        <div class="card">
            <h3>Openstaande bedragen</h3>
        </div>

    </div>

    <div class="overview">
        <h2>Facturenoverzicht</h2>

        <div class="empty-content"></div>
    </div>

@endsection