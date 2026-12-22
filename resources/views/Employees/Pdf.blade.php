<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-size: 12pt;
        }

        h1 {
            font-size: 20pt;
            text-align: center;
            margin-bottom: 4pt;
        }

        .sub {
            text-align: center;
            color: #666;
            margin-bottom: 12pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6pt;
        }

        th {
            background: #198754;
            color: #fff;
        }

        tr:nth-child(even) td {
            background: #f2f2f2;
        }
    </style>
</head>

<body>
    <h1>รายชื่อพนักงาน</h1>
    <div class="sub">ทั้งหมด {{ $employees->count() }} คน · พิมพ์เมื่อ {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">#</th>
                <th style="width: 7%">รูป</th>
                <th style="width: 24%">ชื่อ</th>
                <th style="width: 22%">ตำแหน่ง</th>
                <th style="width: 14%">เบอร์โทร</th>
                <th style="width: 28%">อีเมล</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align: center">
                        @if ($employee->photo)
                            <img src="{{ public_path('storage/' . $employee->photo) }}" width="32" height="32">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->job_description }}</td>
                    <td>{{ $employee->cnum ?? '-' }}</td>
                    <td>{{ $employee->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
