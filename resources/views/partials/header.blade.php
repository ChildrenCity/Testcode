{{-- แถบเมนูด้านบน (Bootstrap navbar) จอเล็กจะยุบเป็นปุ่ม ☰ --}}
<nav class="navbar navbar-expand-sm bg-white border-bottom">
    <div class="container">
        <a href="/" class="navbar-brand d-flex align-items-center gap-2 fw-bold">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-success text-white"
                  style="width: 2rem; height: 2rem;" aria-hidden="true">{{ mb_substr(config('app.name'), 0, 1) }}</span>
            {{ config('app.name') }}
        </a>

        {{-- @auth ... @endauth = แสดงเฉพาะตอน login แล้ว --}}
        @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav"
                    aria-controls="main-nav" aria-expanded="false" aria-label="เปิดเมนู">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="main-nav">
                <ul class="navbar-nav ms-auto align-items-sm-center gap-sm-2">
                    <li class="nav-item">
                        <a href="{{ route('employees.index') }}"
                           class="nav-link {{ request()->is('Employees*', 'employees*') ? 'active fw-semibold' : '' }}">พนักงาน</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        {{-- logout ต้องส่งแบบ POST พร้อม @csrf เหมือนปุ่มลบ --}}
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
    </div>
</nav>
