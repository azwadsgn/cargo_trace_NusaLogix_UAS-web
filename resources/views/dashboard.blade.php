@extends('layouts.app')

@section('title', 'CargoTrace Dashboard')

@section('content')
<script>
    window.location.href = "{{ url('/') }}";
</script>
<div class="text-center py-5">
    <div class="spinner-border text-success" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="text-muted mt-2">Mengarahkan ke dashboard sesuai peran akun Anda...</p>
</div>
@endsection
