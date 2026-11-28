@extends('layouts.app')

@section('title', 'Đăng nhập quản trị')

@section('content')

    <div class="card" style="max-width: 450px; margin: 40px auto;">

        <h2>Đăng nhập chủ sân</h2>

        <form method="POST"
              action="{{ route('login.store') }}">

            @csrf

            <label>Email</label>

            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required>

            <label>Mật khẩu</label>

            <input type="password"
                   name="password"
                   required>

            <br><br>

            <button type="submit">
                Đăng nhập
            </button>

        </form>

    </div>

@endsection
