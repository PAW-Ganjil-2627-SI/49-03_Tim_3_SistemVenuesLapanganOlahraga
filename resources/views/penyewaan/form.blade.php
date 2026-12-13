@extends('layouts.app')
@section('title', 'Form Sewa Alat')

@section('content')
  <a href="{{ route('alat.index') }}" class="btn">&larr; Kembali ke Daftar Alat</a>

  <h1>Form Sewa Perlengkapan Olahraga</h1>
  <p>Silakan isi data pemesan dan pilih perlengkapan yang ingin disewa</p>

  @if ($errors->any())
    <div class="error">
      <ul>
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('sewa.store') }}" method="POST">
    @csrf
    @include('penyewaan.fields', ['penyewaan' => null])
    <input type="submit" value="Konfirmasi dan Bayar">
  </form>
@endsection