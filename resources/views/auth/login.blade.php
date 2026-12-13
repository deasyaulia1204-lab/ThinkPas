@extends('layouts.app')

@section('title', 'Login - ThinkPas')

@section('content')

<div class="login-wrapper">
    <div class="login-container">

        {{-- ========================================
             PANEL KIRI
        ========================================= --}}
        <div class="login-left">

            {{-- LOGO THINKPAS --}}
            <div class="login-brand">
                <img
                    src="{{ asset('images/logo-thinkpas.png') }}"
                    alt="Logo ThinkPas"
                    class="login-logo"
                >
            </div>

            {{-- INTRO --}}
            <div class="login-intro">

                <span class="login-label">
                   Sistem Pengelolaan Jadwal Wajib Lapor
                </span>

                <h1>
                    Ingat Jadwal,<br>
                    Tepat Waktu.
                </h1>

            </div>

            {{-- FOTO GEDUNG BAPAS --}}
            <div class="login-photo">

                <img
                    src="{{ asset('images/foto-bapas.jpg') }}"
                    alt="Gedung Balai Pemasyarakatan Kelas I Banjarmasin"
                    class="login-building-image"
                >

                <div class="login-photo-overlay"></div>

            </div>

        </div>


        {{-- ========================================
             PANEL KANAN
        ========================================= --}}
        <div class="login-right">

            <div class="login-form-wrapper">

                {{-- JUDUL --}}
                <div class="welcome-heading">
                    <h2>Selamat Datang!</h2>
                    <p>Silakan masuk untuk melanjutkan</p>
                </div>


                {{-- NOTIFIKASI BERHASIL --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


                {{-- NOTIFIKASI ERROR --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif


                {{-- FORM LOGIN --}}
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    {{-- USERNAME --}}
                    <div class="mb-3">

                        <label for="username" class="form-label">
                            Username
                        </label>

                        <div class="input-group login-input">

                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                name="username"
                                id="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                value="{{ old('username') }}"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                    </div>


                    {{-- PASSWORD --}}
                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="input-group login-input">

                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            {{-- TOGGLE PASSWORD --}}
                            <button
                                class="input-group-text password-toggle"
                                type="button"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                    </div>


                    {{-- TOMBOL MASUK --}}
                    <button
                        type="submit"
                        class="btn btn-login w-100"
                    >
                        Masuk
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                </form>


                {{-- FOOTER --}}
                <div class="login-footer">

                    <i class="bi bi-laptop"></i>

                    <div>
                        <small>Source by Deasy Aulia</small>

                        <small>
                            Sistem Informasi Kota Cerdas
                        </small>

                        <small>
                            Politeknik Negeri Banjarmasin 2026
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection
