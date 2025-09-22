{{-- บอกว่าจะใช้โครงจาก layouts/app.blade.php --}}
@extends('layouts.app')

{{-- ระบุว่าเนื้อหาส่วนนี้จะเข้าไปแทนที่ @yield('content') --}}
@section('content')
    <h1>Welcome to Homepage!</h1>
    <p>This is the main content of the home page.</p>
@endsection
