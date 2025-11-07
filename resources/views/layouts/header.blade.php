<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">
</head>

<nav class="navbar">
    <a href="#" class="logo">My <span>Personal</span> Website<span>.</span></a>
    <div class="nav">
        <ul>
            <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                <a href="{{ route('beranda') }}">Beranda</a>
            </li>
            <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
                <a href="{{ route('datadiri') }}">Data Diri</a>
            </li>
            <li class="{{ request()->routeIs('aktivitas.index') ? 'active' : '' }}">
                <a href="{{ route('aktivitas') }}">Aktivitas</a>
            </li>
            <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                <a href="{{ route('kontak') }}">Kontak</a>
            </li>
        </ul>
    </div>
</nav>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        margin-top: 40px;
        padding-top: 100px;
        text-decoration: none;
    }

    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.4rem 7%;
        background: linear-gradient(135deg, #6F15C6, #BF009B);
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 9999;
    }

    .navbar .logo {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        font-style: italic;
    }

    .navbar .logo span {
        color: #FFC200;
    }

    .navbar ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 20px;
    }

    .navbar ul li a {
        color: #fff;
        display: inline-block;
        font-size: 1rem;
        margin: 0 0.7rem;
        transition: 0.2s;
    }

    .navbar ul li a:hover {
        font-weight: bold;
        color: #FFC200;
    }

    .active a {
        color: #FFC200;
        font-weight: bold;
    }
</style>
