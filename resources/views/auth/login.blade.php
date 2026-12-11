@extends('layouts.master')

@section('title')
เข้าสู่ระบบ
@endsection

@section('content')
    <div class="mx-auto my-md-4" style="max-width: 24rem;">
        <div class="text-center mb-4">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success text-white fs-4 mb-3"
                  style="width: 3.5rem; height: 3.5rem;" aria-hidden="true">
                <i class="bi bi-person-lock"></i>
            </span>
            <h1 class="h3 fw-bold mb-1">เข้าสู่ระบบ</h1>
            <p class="text-body-secondary mb-0">ระบบจัดการพนักงาน</p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="card card-body shadow-sm border-0 p-4" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">อีเมล</label>
                <div class="input-group has-validation">
                    <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                    <input type="email" id="email" name="email" required autofocus autocomplete="username"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">รหัสผ่าน</label>
                <div class="input-group has-validation">
                    <span class="input-group-text bg-white"><i class="bi bi-key"></i></span>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-box-arrow-in-right"></i> เข้าสู่ระบบ
            </button>
        </form>

        <p class="text-center text-body-secondary mt-3 mb-0">
            ยังไม่มีบัญชี? <a href="{{ route('register') }}" class="link-success">สมัครสมาชิก</a>
        </p>
    </div>
@endsection
