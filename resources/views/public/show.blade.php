@extends('layouts.public')

@section('title', $artikel->judul . ' - Blog Kami')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <img src="{{ asset('storage/gambar/' . $artikel->gambar) }}" class="card-img-top" alt="{{ $artikel->judul }}" style="max-height: 400px; object-fit: cover;">
            <div class="card-body p-4 p-lg-5">
                <span class="badge bg-primary mb-3">{{ $artikel->kategori->nama_kategori }}</span>
                <h2 class="fw-bold mb-3">{{ $artikel->judul }}</h2>
                <div class="d-flex align-items-center mb-4 text-muted small border-bottom pb-3">
                    @if($artikel->penulis->foto)
                        <img src="{{ asset('storage/foto/' . $artikel->penulis->foto) }}" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-circle me-2" style="width: 40px; height: 40px;"></div>
                    @endif
                    <div>
                        <div class="fw-bold text-dark">{{ $artikel->penulis->nama_depan }} {{ $artikel->penulis->nama_belakang }}</div>
                        <div>{{ $artikel->hari_tanggal }}</div>
                    </div>
                </div>
                <div class="article-content" style="line-height: 1.8; font-size: 1.1rem; color: #495057;">
                    {!! nl2br(e($artikel->isi)) !!}
                </div>
                <div class="mt-5 pt-3 border-top">
                    <a href="{{ route('public.index') }}" class="btn btn-light rounded-pill px-4">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 20px;">
            <h5 class="widget-title">Artikel Terkait</h5>
            <div class="mt-3">
                @forelse($artikel_terkait as $terkait)
                    <div class="d-flex mb-3 align-items-center">
                        <img src="{{ asset('storage/gambar/' . $terkait->gambar) }}" class="rounded me-3" style="width: 70px; height: 70px; object-fit: cover;">
                        <div>
                            <a href="{{ route('public.show', $terkait->id) }}" class="text-dark text-decoration-none fw-semibold d-block mb-1" style="font-size: 14px;">{{ Str::limit($terkait->judul, 40) }}</a>
                            <small class="text-muted">{{ $terkait->hari_tanggal }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small">Tidak ada artikel terkait.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
