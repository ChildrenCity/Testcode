@extends('layouts.master')

@section('title')
สมัครสมาชิก
@endsection

@section('content')
    <div class="mx-auto my-md-4" style="max-width: 26rem;">
        <div class="text-center mb-4">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success text-white fs-4 mb-3"
                  style="width: 3.5rem; height: 3.5rem;" aria-hidden="true">
                <i class="bi bi-person-plus"></i>
            </span>
            <h1 class="h3 fw-bold mb-1">สมัครสมาชิก</h1>
            <p class="text-body-secondary mb-0">สร้างบัญชีเพื่อเข้าใช้ระบบจัดการพนักงาน</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="card card-body shadow-sm border-0 p-4" novalidate>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">ชื่อ</label>
                <div class="input-group has-validation">
                    <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                    <input type="text" id="name" name="name" required autofocus autocomplete="name" maxlength="255"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">อีเมล</label>
                <div class="input-group has-validation">
                    <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                    <input type="email" id="email" name="email" required autocomplete="username" maxlength="255"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">รหัสผ่าน <span class="text-body-secondary">(อย่างน้อย 8 ตัว)</span></label>
                <div class="input-group has-validation">
                    <span class="input-group-text bg-white"><i class="bi bi-key"></i></span>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">ยืนยันรหัสผ่าน</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-key-fill"></i></span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                           class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-person-plus"></i> สมัครสมาชิก
            </button>
        </form>

        <p class="text-center text-body-secondary mt-3 mb-0">
            มีบัญชีอยู่แล้ว? <a href="{{ route('login') }}" class="link-success">เข้าสู่ระบบ</a>
        </p>
    </div>
@endsection
