<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อพนักงาน</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #ffab03;
            --surface: #ffffff;
            --ink: #1f2328;
            --muted: #6b7079;
            --line: #e4e1da;
            --accent: #1f6f5c;
            --accent-soft: #e3f0ec;
            --danger: #b3261e;
            --danger-soft: #fbe9e7;
            --radius: 12px;
        }

        * { box-sizing: border-box; }
        [hidden] { display: none !important; }

        body {
            margin: 0;
            font-family: "IBM Plex Sans Thai", system-ui, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            color: var(--ink);
            background: var(--bg);
        }

        .page {
            width: min(100% - 2rem, 72rem);
            margin: 0 auto;
            padding: 3rem 0 4rem;
        }

        /* ---------- หัวเรื่อง ---------- */
        .page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .page-head h1 {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .page-head p {
            margin: 0.25rem 0 0;
            color: var(--muted);
        }

        .search {
            position: relative;
            width: min(100%, 20rem);
        }

        .search input {
            width: 100%;
            padding: 0.6rem 0.9rem 0.6rem 2.4rem;
            font: inherit;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 999px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .search input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .search svg {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            translate: 0 -50%;
            color: var(--muted);
            pointer-events: none;
        }

        /* ---------- ตาราง ---------- */
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 0.8rem 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-align: left;
            color: var(--muted);
            background: #faf9f6;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        tbody td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fbfaf7; }

        .person {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .avatar {
            flex: none;
            width: 2.25rem;
            height: 2.25rem;
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-weight: 600;
            color: var(--accent);
            background: var(--accent-soft);
        }

        .name { font-weight: 600; }

        .job {
            display: inline-block;
            padding: 0.15rem 0.6rem;
            font-size: 0.85rem;
            border-radius: 999px;
            background: #f0eee9;
        }

        .muted { color: var(--muted); }

        a.link {
            color: var(--ink);
            text-decoration: none;
            border-bottom: 1px dashed var(--line);
        }
        a.link:hover { color: var(--accent); border-color: var(--accent); }

        /* ---------- ปุ่ม ---------- */
        .actions {
            display: flex;
            gap: 0.4rem;
            justify-content: flex-end;
        }

        .actions form { margin: 0; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.4rem 0.75rem;
            font: inherit;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            transition: background .15s, border-color .15s;
        }

        .btn-edit {
            color: var(--accent);
            background: var(--accent-soft);
        }
        .btn-edit:hover { border-color: var(--accent); }

        .btn-delete {
            color: var(--danger);
            background: var(--danger-soft);
        }
        .btn-delete:hover { border-color: var(--danger); }

        .btn:focus-visible {
            outline: 2px solid var(--ink);
            outline-offset: 2px;
        }

        /* ---------- ไม่มีข้อมูล ---------- */
        .empty {
            padding: 3.5rem 1rem;
            text-align: center;
            color: var(--muted);
        }

        .empty strong {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 1.05rem;
            color: var(--ink);
        }

        /* ---------- มือถือ: แสดงเป็นการ์ดทีละคน ---------- */
        @media (max-width: 760px) {
            .page { padding-top: 2rem; }
            .search { width: 100%; }

            thead { display: none; }
            table, tbody, tr, td { display: block; }

            tbody tr {
                padding: 1rem;
                border-bottom: 1px solid var(--line);
            }
            tbody tr:last-child { border-bottom: 0; }

            tbody td {
                display: flex;
                gap: 1rem;
                padding: 0.3rem 0;
                border: 0;
            }

            tbody td[data-label]::before {
                content: attr(data-label);
                flex: none;
                width: 5.5rem;
                color: var(--muted);
                font-size: 0.85rem;
            }

            td.cell-person { padding-bottom: 0.6rem; }
            .actions { justify-content: flex-start; padding-top: 0.6rem; }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="page-head">
            <div>
                <h1>รายชื่อพนักงาน</h1>
                <p>ทั้งหมด {{ $employees->count() }} คน</p>
                <a href="{{ route('employees.create') }}" class="btn btn-edit">+ เพิ่มพนักงาน</a>
            </div>

            @if ($employees->isNotEmpty())
                <label class="search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                    <input type="search" id="employee-search" placeholder="ค้นหาชื่อ ตำแหน่ง หรืออีเมล" aria-label="ค้นหาพนักงาน">
                </label>
            @endif
        </header>

        <div class="card">
            @if ($employees->isEmpty())
                <div class="empty">
                    <strong>ยังไม่มีข้อมูลพนักงาน</strong>
                    เมื่อเพิ่มพนักงานแล้ว รายชื่อจะแสดงที่นี่
                </div>
            @else
                <table id="employees-table">
                    <thead>
                        <tr>
                            <th>ชื่อ</th>
                            <th>ตำแหน่งงาน</th>
                            <th>เบอร์ติดต่อ</th>
                            <th>อีเมล</th>
                            <th>ที่อยู่</th>
                            <th><span hidden>การจัดการ</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td class="cell-person">
                                    <div class="person">
                                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                                        <span class="name">{{ $employee->name }}</span>
                                    </div>
                                </td>
                                <td data-label="ตำแหน่ง">
                                    <span class="job">{{ $employee->job_description }}</span>
                                </td>
                                <td data-label="เบอร์ติดต่อ">
                                    <a class="link" href="tel:{{ $employee->cnum }}">{{ $employee->cnum }}</a>
                                </td>
                                <td data-label="อีเมล">
                                    <a class="link" href="mailto:{{ $employee->email }}">{{ $employee->email }}</a>
                                </td>
                                <td data-label="ที่อยู่" class="muted">{{ $employee->address }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="/employees/{{ $employee->id }}/edit" class="btn btn-edit">แก้ไข</a>
                                        <form action="/employees/{{ $employee->id }}" method="POST"
                                              onsubmit="return confirm('ลบ {{ addslashes($employee->name) }} ออกจากรายชื่อใช่ไหม?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete">ลบ</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="empty" id="no-results" hidden>
                    <strong>ไม่พบพนักงานที่ค้นหา</strong>
                    ลองพิมพ์คำอื่นดู
                </div>
            @endif
        </div>
    </main>

    <script>
        // ค้นหาในตาราง (กรองแถวที่ไม่ตรงคำค้นออก)
        const search = document.getElementById('employee-search');
        if (search) {
            const rows = document.querySelectorAll('#employees-table tbody tr');
            const table = document.getElementById('employees-table');
            const noResults = document.getElementById('no-results');

            search.addEventListener('input', () => {
                const q = search.value.trim().toLowerCase();
                let shown = 0;
                rows.forEach(row => {
                    const match = row.textContent.toLowerCase().includes(q);
                    row.hidden = !match;
                    if (match) shown++;
                });
                table.hidden = shown === 0;
                noResults.hidden = shown !== 0;
            });
        }
    </script>
</body>
</html>
