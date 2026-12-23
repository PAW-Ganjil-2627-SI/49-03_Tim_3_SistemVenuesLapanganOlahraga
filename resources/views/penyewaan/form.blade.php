@extends('layouts.app')
@section('title', 'Form Sewa Alat')

@section('content')
  <header class="page-header">
    <p class="eyebrow">Penyewaan</p>
    <h1>Form Sewa Perlengkapan Olahraga</h1>
    <p>Isi data pemesan dan pilih perlengkapan yang ingin disewa.</p>
  </header>

  @if ($errors->any())
    <div class="message error">
      <ul>
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <section class="panel">
    <form action="{{ route('sewa.store') }}" method="POST">
      @csrf
      @include('penyewaan.fields', ['penyewaan' => null])
      <div class="form-actions">
        <button class="button primary" type="submit">Konfirmasi dan Bayar</button>
        <a href="{{ route('alat.index') }}" class="button secondary">Kembali ke Perlengkapan</a>
      </div>
    </form>
  </section>
@endsection