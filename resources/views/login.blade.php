@extends('layouts.app')

@section('title', 'Login - HEPI KOPI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush

@section('content')
<div class="login-container">
    <div class="login-card two-columns">

        <div class="col-left">
            <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="HEPI KOPI">
            </div>
        </div>

        <!-- Kolom kanan: daftar karyawan & form PIN -->
        <div class="col-right">
            <div class="col-right-inner">
                <h2>Nama karyawan</h2>
                <div class="user-items">
                    @foreach($users as $user)
                    <div class="user-item" data-nama="{{ $user->nama }}" data-role="{{ $user->role }}">
                        <span class="name">{{ $user->nama }}</span>
                        <span class="role">{{ $user->role == 'owner' ? 'Owner' : 'Kasir' }}</span>
                    </div>
                    @endforeach
                </div>

                <!-- Form PIN dengan slide up -->
                <div class="pin-form-wrapper" id="pinFormWrapper">
                    <div class="pin-form" id="pinForm">
                        <h3 id="selectedUserName"></h3>
                        <form method="POST" action="{{ url('/login') }}" id="loginForm">
                            @csrf
                            <input type="hidden" name="nama" id="inputNama">
                            <div class="input-group">
                                <input type="password" name="pin" id="pin" class="pin-input" placeholder="Masukkan PIN" autocomplete="off" required>
                            </div>
                            <div id="pinError" class="error-msg">
                                @if ($errors->any())
                                    {{ $errors->first() }}
                                @endif
                            </div>
                            <button type="submit" class="btn-confirm">Confirm</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userItems = document.querySelectorAll('.user-item');
        const pinFormWrapper = document.getElementById('pinFormWrapper');
        const selectedUserNameSpan = document.getElementById('selectedUserName');
        const inputNama = document.getElementById('inputNama');
        const pinInput = document.getElementById('pin');
        const pinErrorDiv = document.getElementById('pinError');
        const loginForm = document.getElementById('loginForm');

        function clearSelected() {
            userItems.forEach(item => item.classList.remove('selected'));
        }

        userItems.forEach(item => {
            item.addEventListener('click', function() {
                clearSelected();
                this.classList.add('selected');
                const nama = this.getAttribute('data-nama');
                selectedUserNameSpan.textContent = nama;
                inputNama.value = nama;
                pinFormWrapper.classList.add('show');
                pinInput.focus();
                if (pinErrorDiv) pinErrorDiv.textContent = '';
                pinErrorDiv.style.color = '';
            });
        });

        // Handle form submission to ensure nama is set
        loginForm.addEventListener('submit', function(e) {
            if (!inputNama.value.trim()) {
                e.preventDefault();
                pinErrorDiv.textContent = 'Silakan pilih nama karyawan terlebih dahulu.';
                pinErrorDiv.style.color = '#D10101';
            }
        });

        // Jika ada error dari server, tampilkan form dan pilih user yang error
        @if($errors->any())
            pinFormWrapper.classList.add('show');
            let errorNama = "{{ old('nama') }}";
            if (errorNama) {
                selectedUserNameSpan.textContent = errorNama;
                inputNama.value = errorNama;
                userItems.forEach(item => {
                    if (item.getAttribute('data-nama') === errorNama) {
                        item.classList.add('selected');
                    } else {
                        item.classList.remove('selected');
                    }
                });
            }
            pinInput.focus();
        @endif
    });
</script>
@endpush