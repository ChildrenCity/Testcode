@extends('layouts.master')

@section('title')
    หน้าจัดการพนักงาน
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">รายชื่อพนักงาน</h1>
            <p class="text-body-secondary mb-0">ทั้งหมด {{ $employees->count() }} คน</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if ($employees->isNotEmpty())
                <div class="input-group" style="width: 16rem;">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" id="job-search" class="form-control" placeholder="ค้นหาตำแหน่ง"
                        aria-label="ค้นหาตำแหน่งงาน">
                </div>
            @endif

            <a href="{{ route('employees.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg"></i> เพิ่มพนักงาน
            </a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('employees.pdf') }}" target="_blank" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
            @endif
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="status">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="ปิด"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        @if ($employees->isEmpty())
            <div class="card-body text-center text-body-secondary py-5">
                <i class="bi bi-people fs-1 d-block mb-2"></i>
                <strong class="d-block text-body">ยังไม่มีข้อมูลพนักงาน</strong>
                เมื่อเพิ่มพนักงานแล้ว รายชื่อจะแสดงที่นี่
            </div>
        @else
            <div class="table-responsive">
                <table id="employees-table" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ชื่อ</th>
                            <th>ตำแหน่งงาน</th>
                            <th>เบอร์ติดต่อ</th>
                            <th>อีเมล</th>
                            <th>ที่อยู่</th>
                            <th class="pe-3"><span class="visually-hidden">การจัดการ</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($employee->photo)
                                            <img src="{{ asset('storage/' . $employee->photo) }}" alt=""
                                                class="rounded-circle object-fit-cover flex-shrink-0"
                                                style="width: 2.25rem; height: 2.25rem;">
                                        @else
                                            <span
                                                class="d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle bg-success-subtle text-success fw-semibold"
                                                style="width: 2.25rem; height: 2.25rem;" aria-hidden="true">
                                                {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                                            </span>
                                        @endif
                                        <span class="name fw-semibold text-nowrap">{{ $employee->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="job badge rounded-pill text-bg-light border fw-normal">{{ $employee->job_description }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="tel:{{ $employee->cnum }}"
                                        class="link-body-emphasis link-underline-opacity-0">{{ $employee->cnum }}</a>
                                </td>
                                <td>
                                    <a href="mailto:{{ $employee->email }}"
                                        class="link-body-emphasis link-underline-opacity-0">{{ $employee->email }}</a>
                                </td>
                                <td class="text-body-secondary small" style="min-width: 14rem;">{{ $employee->address }}
                                </td>
                                <td class="pe-3">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('employees.edit', $employee->id) }}"
                                            class="btn btn-sm btn-outline-success text-nowrap">
                                            <i class="bi bi-pencil"></i> แก้ไข
                                        </a>
                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                            class="m-0"
                                            onsubmit="return confirm('ลบ {{ addslashes($employee->name) }} ออกจากรายชื่อใช่ไหม?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger text-nowrap">
                                                <i class="bi bi-trash"></i> ลบ
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-body text-center text-body-secondary py-5" id="no-results" hidden>
                <i class="bi bi-search fs-1 d-block mb-2"></i>
                <strong class="d-block text-body">ไม่พบพนักงานที่ค้นหา</strong>
                ลองพิมพ์คำอื่นดู
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        const jobSearch = document.getElementById('job-search');

        if (jobSearch) {
            const table = document.getElementById('employees-table');
            const noResults = document.getElementById('no-results');
            const rows = [...table.querySelectorAll('tbody tr')].map(row => ({
                row,
                job: row.querySelector('.job').textContent.toLowerCase(),
            }));

            function filter() {
                const j = jobSearch.value.trim().toLowerCase();
                let shown = 0;
                rows.forEach(({
                    row,
                    job
                }) => {
                    const match = job.includes(j);
                    row.hidden = !match;
                    if (match) shown++;
                });
                table.hidden = shown === 0;
                noResults.hidden = shown !== 0;
            }

            jobSearch.addEventListener('input', filter);
        }
    </script>
@endpush
