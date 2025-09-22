<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My App</title>
    {{-- Vite จะจัดการรวม CSS และ JS ให้โดยอัตโนมัติ --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header>
        {{-- เรียกใช้ไฟล์ย่อยด้วย @include --}}
        @include('layouts.partials.header')
    </header>

    <main>
        {{-- @yield คือจุดที่จะให้เนื้อหาของแต่ละหน้ามาแสดง --}}
        @yield('content')
    </main>

    <footer>
        @include('layouts.partials.footer')
    </footer>
</body>

</html>
