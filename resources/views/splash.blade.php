@extends('layouts.app')

@section('title', 'Splash - HEPI KOPI')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/splash.css') }}">
@endpush

@section('content')
<div class="splash-container">
    <div class="logo-wrapper">
        <!-- Ganti logo.png dengan file logo asli kamu nanti. Letakkan di public/images/logo.png -->
        <img src="{{ asset('images/logo.png') }}" alt="HEPI KOPI">
    </div>
    <div class="loading-text">Loading ...</div>
</div>
@endsection

@push('scripts')
<script>
    // Redirect ke halaman login setelah 2 detik
    setTimeout(function() {
        window.location.href = "{{ url('/login') }}";
    }, 2000);
</script>
@endpush
