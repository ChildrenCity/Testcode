<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การแปลงร่าง | ฟรันซ์ คาฟคา</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chonburi&family=Trirong:ital,wght@0,400;1,400&display=swap" rel="stylesheet">

    <style>
        :root {
            --wall: #cfcdb4;       /* วอลเปเปอร์ซีดจาง */
            --wall-line: #bdba9c;
            --ink: #2a2017;        /* สีเปลือกแมลง ใช้เป็นสีตัวอักษร */
            --wood: #5b4330;       /* บานประตู */
            --wood-dark: #3e2d20;
            --light: #f2e6b8;      /* แสงลอดใต้ประตู */
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "Trirong", Georgia, serif;
            font-size: 1.0625rem;
            line-height: 1.85;
            color: var(--ink);
            background-color: var(--wall);
            /* ลายวอลเปเปอร์แถบตั้ง */
            background-image: repeating-linear-gradient(90deg,
                transparent 0 46px,
                var(--wall-line) 46px 47px,
                transparent 47px 52px,
                var(--wall-line) 52px 53px,
                transparent 53px 96px);
        }

        .hero {
            width: min(100% - 2rem, 64rem);
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 3rem;
            align-items: end;
            padding-block: 3rem;
        }

        h1 {
            font-family: "Chonburi", serif;
            font-weight: 400;
            font-size: clamp(2.5rem, 7vw, 4.75rem);
            line-height: 1.3;
            margin: 0;
        }

        .original {
            font-style: italic;
            font-size: 1.375rem;
            margin: 0.25rem 0 2rem;
        }

        .byline {
            font-size: 0.875rem;
            margin: 0 0 2.5rem;
        }

        blockquote {
            margin: 0;
            padding-left: 1.25rem;
            border-left: 3px solid var(--ink);
            font-size: 1.375rem;
            line-height: 1.75;
            max-width: 30rem;
        }

        blockquote footer {
            font-size: 0.875rem;
            margin-top: 0.75rem;
        }

        /* ---------- ประตู ---------- */
        .doorway {
            position: relative;
            width: min(100%, 17rem);
            aspect-ratio: 1 / 2.15;
            justify-self: center;
            background: var(--ink);               /* ความมืดหลังประตู */
            border: 14px solid var(--wood-dark);
            border-bottom-width: 6px;
            perspective: 900px;
        }

        .doorway::after {                         /* แสงลอดใต้ประตู */
            content: "";
            position: absolute;
            left: -14px; right: -14px; bottom: -14px;
            height: 8px;
            background: var(--light);
            filter: blur(4px);
            opacity: 0.85;
        }

        .door-leaf {
            position: absolute;
            inset: 0;
            background: var(--wood);
            transform-origin: left center;
            display: grid;
            grid-template-rows: 1fr 1.4fr;
            gap: 10%;
            padding: 14% 16%;
        }

        .door-leaf span {                         /* ลูกฟักประตู */
            border: 3px solid var(--wood-dark);
        }

        .keyhole {
            position: absolute;
            right: 12%; top: 52%;
            width: 10px; height: 18px;
            background: var(--ink);
            border-radius: 5px 5px 2px 2px;
        }

        /* ประตูแง้มออกช้า ๆ ครั้งเดียวตอนเปิดหน้า */
        @media (prefers-reduced-motion: no-preference) {
            .door-leaf { animation: ajar 2.8s 0.6s cubic-bezier(.6,.05,.3,1) forwards; }
            @keyframes ajar { to { transform: rotateY(-32deg); } }
        }
        @media (prefers-reduced-motion: reduce) {
            .door-leaf { transform: rotateY(-32deg); }
        }

        /* มือถือ: เรียงเป็นคอลัมน์เดียว ประตูขึ้นก่อน */
        @media (max-width: 760px) {
            .hero { grid-template-columns: 1fr; gap: 2rem; }
            .doorway { width: min(60%, 13rem); order: -1; }
        }
    </style>

    @yield('css')
</head>
<body>
    <div class="hero">
        <div>
            <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">ออกจากระบบ ({{ auth()->user()->name }})</button>
    </form>
            </div>
        </div>
    </div>
</body>
</html>
