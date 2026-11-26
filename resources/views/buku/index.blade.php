@extends('layouts.app')

@section('title', 'Daftar Buku - Pustaka Kita')

@section('content')

<div class="book-page">

    <div class="book-count">
        Menampilkan
        <strong>{{ count($daftarBuku) }}</strong>
        buku
    </div>


    @if(count($daftarBuku) > 0)

        <div class="book-grid">

            @foreach($daftarBuku as $buku)

                <div class="book-card">

                    <div class="book-cover">

                        <img
                            src="{{ asset($buku['gambar']) }}"
                            alt="{{ $buku['judul'] ?? 'Buku' }}"
                        >

                        <span>
                            {{ $buku['kategori'] ?? 'Novel' }}
                        </span>

                    </div>


                    <div class="book-content">

                        <h3>
                            {{ $buku['judul'] ?? 'Judul Buku' }}
                        </h3>
                        

                        <div class="book-footer">

                            <a
                                href="{{ route('buku.show', $buku['id']) }}"
                                class="book-detail-link"
                            >
                                Lihat Detail
                            </a>

                            <span class="book-arrow">
                                →
                            </span>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-book">

            <p>
                Maaf, buku yang kamu cari tidak ditemukan.
            </p>

            <a
                href="{{ route('buku.index') }}"
                class="empty-book-button"
            >
                Kembali ke semua buku
            </a>

        </div>

    @endif

</div>

@endsection

