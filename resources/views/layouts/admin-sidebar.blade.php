<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Verdana System' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #eff6ff; /* biru soft */
    }

    .layout {
        display: flex;
    }

    /* Sidebar */
    .sidebar {
        width: 220px;
        height: 100vh;
        background: linear-gradient(180deg, #3b82f6, #2563eb); /* biru */
        color: white;
        padding: 20px;
        position: fixed;
        box-shadow: 4px 0 20px rgba(37, 99, 235, 0.25);
    }

    .sidebar h2 {
        margin-bottom: 20px;
        font-size: 20px;
        font-weight: bold;
    }

    .nav a {
        display: block;
        color: white;
        text-decoration: none;
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 6px;
        transition: 0.2s;
    }

    .nav a:hover {
        background: rgba(255,255,255,0.2);
    }

    .nav .active {
        background: white;
        color: #2563eb;
        font-weight: bold;
    }

    /* Main */
    .main {
        margin-left: 220px;
        padding: 20px;
        width: 100%;
    }

    /* Logout button */
    .sidebar button {
        margin-top: 20px;
        padding: 8px;
        border: none;
        border-radius: 6px;
        background: white;
        color: #2563eb;
        cursor: pointer;
        width: 100%;
        font-weight: 600;
        transition: 0.2s;
    }

    .sidebar button:hover {
        background: #dbeafe;
    }

    /* Mobile */
    @media (max-width: 768px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
        }

        .main {
            margin-left: 0;
        }
    }
</style>
</head>
<body>

<div class="layout">

    {{-- Sidebar --}}
    <div class="sidebar">
        <h2 class="font-bold">Toko</h2>

        <div class="nav">

            <a href="{{ route('supplier.index') }}"
               class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                Supplier
            </a>

            <a href="{{ route('barang.index') }}"
               class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                Barang
            </a>

            <a href="{{ route('gerai.index') }}"
               class="{{ request()->routeIs('gerai.*') ? 'active' : '' }}">
                Gerai
            </a>
            <a href="{{ route('distribusiAdmin.index') }}"
               class="{{ request()->routeIs('distribusi.*') ? 'active' : '' }}">
                Distribusi
            </a>
            <a href="{{ route('transaksiAdmin.index') }}"
               class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                Transaksi
            </a>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button style="margin-top:20px;padding:8px;border:none;border-radius:5px;background:white;color:#22c55e;cursor:pointer;">
                Logout
            </button>
        </form>
    </div>

    {{-- Main Content --}}
    <div class="main">
        @yield('content')
    </div>

</div>

</body>
</html>