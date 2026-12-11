<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'หน้าหลัก') | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- ปรับ Bootstrap เล็กน้อย: ใช้ฟอนต์ไทย --}}
    <style>
        :root {
            --bs-body-font-family: "IBM Plex Sans Thai", system-ui, sans-serif;
        }
    </style>

    {{-- CSS เฉพาะของแต่ละหน้า --}}
    @yield('css')
</head>
{{-- d-flex flex-column min-vh-100 + flex-grow-1 ที่ main = ดัน footer ไปอยู่ล่างสุดเสมอ --}}
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">
    @include('partials.header')

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

    {{-- JavaScript เฉพาะของแต่ละหน้า --}}
    @stack('scripts')
</body>
</html>
