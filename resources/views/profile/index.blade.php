@extends('layouts.app')

@section('content')

<style>

    .profile-dropdown-btn small {
    display: block;
    font-size: 10px;
    margin-top: 3px;
    color: #fce4ec;
}
    /* NAVBAR KHUSUS PROFIL */
    .profile-navbar {
    background: #ad1457;
    width: 100vw;
    margin-left: calc(50% - 50vw);
    padding: 13px 5%;
    box-sizing: border-box;
}
    

    .profile-nav-inner {
        display: flex;
        align-items: center;
        gap: 28px;
    }

    .profile-nav-inner > a,
    .profile-dropdown-btn {
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .profile-dropdown {
        position: relative;
        margin-left: auto;
    }

    .profile-dropdown-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 10px;
    }

    .profile-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%;
        min-width: 170px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,.15);
        overflow: hidden;
        z-index: 100;
    }

    .profile-dropdown:hover .profile-dropdown-menu,
    .profile-dropdown:focus-within .profile-dropdown-menu {
        display: block;
    }

    .profile-dropdown-menu a,
    .profile-dropdown-menu button {
        display: block;
        width: 100%;
        padding: 12px 15px;
        color: #c2185b;
        background: white;
        border: none;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .profile-dropdown-menu a:hover,
    .profile-dropdown-menu button:hover {
        background: #fce4ec;
    }

    /* KONTEN PROFIL */
    .profile-page {
        max-width: 950px;
        margin: 40px auto;
        padding: 0 20px 40px;
        color: #333;
    }

    .profile-heading {
        margin-bottom: 25px;
    }

    .profile-heading h1 {
        color: #c2185b;
        margin-bottom: 8px;
    }

    .profile-heading p {
        color: #777;
    }

    .profile-card {
        background: white;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(194, 24, 91, 0.10);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 25px;
        border-bottom: 1px solid #f5d5e1;
    }

    .profile-avatar {
        width: 85px;
        height: 85px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #fce4ec;
        color: #c2185b;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 35px;
        font-weight: bold;
    }

    .profile-header h2 {
        margin: 0 0 8px;
        color: #c2185b;
    }

    .profile-header p {
        margin: 0;
        color: #777;
    }

    .profile-status {
        display: inline-block;
        margin-top: 12px;
        background: #fce4ec;
        color: #c2185b;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .profile-section-title {
        color: #c2185b;
        margin: 28px 0 18px;
    }

    .profile-form-group {
        margin-bottom: 18px;
    }

    .profile-form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    .profile-form-group input {
        width: 100%;
        padding: 13px;
        border: 1px solid #f3c2d4;
        border-radius: 9px;
        background: #fffafd;
        font-size: 15px;
        box-sizing: border-box;
    }

    @media (max-width: 600px) {
        .profile-nav-inner {
            flex-wrap: wrap;
            gap: 15px;
        }

        .profile-dropdown {
            margin-left: 0;
        }

        .profile-page {
            margin-top: 25px;
        }

        .profile-card {
            padding: 22px;
        }

        .profile-header {
            flex-wrap: wrap;
        }
    }
</style>


<nav class="profile-navbar">
    <div class="profile-nav-inner">

        <a href="{{ route('home') }}">Beranda</a>

        <a href="{{ route('dashboard') }}">Dashboard</a>

        <a href="{{ route('enrollments.create') }}">
            Form Pendaftaran
        </a>

        <div class="profile-dropdown">

            <button type="button" class="profile-dropdown-btn">
                {{ ucfirst(auth()->user()->role) }} ▼
                <small>
                    ROLE: {{ strtoupper(auth()->user()->role) }}
                </small>
            </button>

            <div class="profile-dropdown-menu">

                <a href="{{ route('profile') }}">
                    Profil Saya
                </a>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('users.index') }}">
                        Kelola Akun
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>

            </div>
        </div>

    </div>
</nav>

<main class="profile-page">

    <div class="profile-heading">
        <h1>Profil Saya</h1>
        <p>Selamat datang di halaman profil akun KursusKu.</p>
    </div>

    <section class="profile-card">

        <div class="profile-header">

            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <h2>{{ auth()->user()->name }}</h2>
                <p>{{ auth()->user()->email }}</p>

                <span class="profile-status">
                    ● Akun Aktif
                </span>
            </div>

        </div>

        <h3 class="profile-section-title">
            Informasi Akun
        </h3>

        <div class="profile-form-group">
            <label>Nama Lengkap</label>
            <input type="text"
                   value="{{ auth()->user()->name }}"
                   readonly>
        </div>

        <div class="profile-form-group">
            <label>Alamat Email</label>
            <input type="email"
                   value="{{ auth()->user()->email }}"
                   readonly>
        </div>

        <div class="profile-form-group">
            <label>Role Akun</label>
            <input type="text"
                   value="{{ ucfirst(auth()->user()->role) }}"
                   readonly>
        </div>

        <div class="profile-form-group">
            <label>Status Akun</label>
            <input type="text"
                   value="Aktif"
                   readonly>
        </div>

    </section>

</main>

@endsection
