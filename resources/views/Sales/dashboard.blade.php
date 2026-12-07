@extends('layouts.dashboard')

@section('title', 'Sales Dashboard')

@section('navigation')
    <a href="#">Klanten</a>
    <a href="#">Offertes</a>
    <a href="#">Contracten</a>
    <a href="#">Kalender</a>
@endsection

@section('content')

    <div class="dashboard-cards">

        <div class="card">
            <h3>Klanten</h3>
        </div>

        <div class="card">
            <h3>Openstaande offertes</h3>
        </div>

        <div class="card">
            <h3>Actieve contracten</h3>
        </div>

        <div class="card">
            <h3>Afspraken</h3>
        </div>

    </div>

    <div class="overview">
        <h2>Salesoverzicht</h2>

        <div class="empty-content"></div>
    </div>

@endsection