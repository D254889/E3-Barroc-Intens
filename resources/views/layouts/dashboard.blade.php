<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Barroc Intens</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <aside class="sidebar">
        <div class="logo">Barroc Intens</div>

        <nav>
            <a href="#" class="active">Dashboard</a>

            @yield('navigation')
        </nav>
    </aside>

    <main class="main-content">

<header class="header">
    <h1>@yield('title')</h1>

    <div class="header-right">
        <div class="profile"></div>

        <img src="{{ asset('images/Logo6_klein.png') }}"
             alt="Barroc Intens"
             class="header-logo">
    </div>
</header>

        <section class="dashboard-content">
            @yield('content')
        </section>

    </main>

</body>
</html>