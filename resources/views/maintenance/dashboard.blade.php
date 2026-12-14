@extends('layouts.dashboard')

@section('title', 'Maintenance Dashboard')

@section('navigation')
    <a href="#">Onderhoud</a>
    <a href="#">Storingen</a>
    <a href="#">Machines</a>
    <a href="#">Kalender</a>
@endsection

@section('content')

    <div class="dashboard-cards">

        <div class="card">
            <h3>Onderhoudsafspraken</h3>
        </div>

        <div class="card">
            <h3>Openstaande storingen</h3>
        </div>

        <div class="card">
            <h3>Machines</h3>
        </div>

        <div class="card">
            <h3>Afgeronde werkzaamheden</h3>
        </div>

    </div>

    <div class="overview">
        <h2>Onderhoudsoverzicht</h2>

        <div class="empty-content"></div>
    </div>

@endsection