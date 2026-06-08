@extends('layouts.public')

@section('title', 'Beranda - Blog Kami')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <h3 class="mb-4 fw-bold text-dark">Artikel Terbaru</h3>
        @forelse($artikel as $item)
            <div class="card article-card mb-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ asset('storage/gambar/' . $item->gambar) }}" alt="{{ $item->judul }}" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 200px;">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body d-flex flex-column h-100">
                            <span class="badge bg-primary w-auto align-self-start mb-2">{{ $item->kategori->nama_kategori }}</span>
                            <h5 class="card-title fw-bold text-dark">{{ $item->judul }}</h5>
                            <p class="card-text text-muted small mb-3">
                                Oleh {{ $item->penulis->nama_depan }} {{ $item->penulis->nama_belakang }} | {{ $item->hari_tanggal }}
                            </p>
                            <p class="card-text flex-grow-1">{{ Str::limit($item->isi, 120) }}</p>
                            <a href="{{ route('public.show', $item->id) }}" class="btn btn-outline-primary btn-sm align-self-start rounded-pill px-4 mt-2">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">Belum ada artikel.</div>
        @endforelse
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 20px;">
            <h5 class="widget-title">Kategori Artikel</h5>
            <div class="mt-3">
                <a href="{{ route('public.index') }}" class="category-link fw-bold">Semua Artikel</a>
                @foreach($kategori as $kat)
                    <a href="{{ route('public.index', ['kategori' => $kat->id]) }}" class="category-link">
                        {{ $kat->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
