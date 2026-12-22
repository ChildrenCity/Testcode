@extends('layouts.master')

@section('title')
    แก้ไขข้อมูลพนักงาน
@endsection

@section('content')
    <div class="mx-auto" style="max-width: 40rem;">
        <a href="{{ route('employees.index') }}" class="link-secondary link-underline-opacity-0 d-inline-block mb-3">
            <i class="bi bi-arrow-left"></i> กลับไปหน้ารายชื่อ
        </a>
        <h1 class="h3 fw-bold mb-4">แก้ไขข้อมูลพนักงาน</h1>

        <form action="{{ route('employees.update', $employee->id) }}" method="POST"
            class="card card-body shadow-sm border-0 p-4" novalidate enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="photo" class="form-label">รูปพนักงาน <span class="text-body-secondary">(ไม่บังคับ, ไม่เกิน 2
                        MB)</span></label>
                <div class="d-flex align-items-center gap-3">
                    @if ($employee->photo)
                        <img src="{{ asset('storage/' . $employee->photo) }}" alt="รูปปัจจุบัน"
                            class="rounded-circle object-fit-cover flex-shrink-0" style="width: 4rem; height: 4rem;">
                    @endif
                    <div class="flex-grow-1">
                        <input type="file" id="photo" name="photo" accept="image/*"
                            class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($employee->photo)
                            <div class="form-text">ไม่เลือกไฟล์ = ใช้รูปเดิม</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">ชื่อ</label>
                <input type="text" id="name" name="name" maxlength="255" required
                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $employee->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="job_description" class="form-label">ตำแหน่งงาน</label>
                <input type="text" id="job_description" name="job_description" maxlength="255" required
                    class="form-control @error('job_description') is-invalid @enderror"
                    value="{{ old('job_description', $employee->job_description) }}">
                @error('job_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label for="cnum" class="form-label">เบอร์ติดต่อ <span
                            class="text-body-secondary">(ไม่บังคับ)</span></label>
                    <input type="tel" id="cnum" name="cnum" maxlength="30"
                        class="form-control @error('cnum') is-invalid @enderror" value="{{ old('cnum', $employee->cnum) }}">
                    @error('cnum')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-sm-6 mb-3">
                    <label for="email" class="form-label">อีเมล</label>
                    <input type="email" id="email" name="email" maxlength="60" required
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $employee->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">ที่อยู่</label>
                <textarea id="address" name="address" maxlength="255" required rows="3"
                    class="form-control @error('address') is-invalid @enderror">{{ old('address', $employee->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 mt-2">
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">ยกเลิก</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg"></i> บันทึก
                </button>
            </div>
        </form>
    </div>
@endsection
