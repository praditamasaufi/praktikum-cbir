@extends('layouts.app')

@section('title', 'Detail Gambar')

@section('content')

    <div class="card col-md-8">
        <img
            src="{{ asset('storage/' . $image->image_path) }}"
            class="card-img-top"
            alt="{{ $image->name }}"
        >

        <div class="card-body">
            <h4 class="card-title">
                {{ $image->name }}
            </h4>

            <p class="card-text">
                {{ $image->description }}
            </p>

            <p>
                <strong>Lokasi file:</strong>
                storage/{{ $image->image_path }}
            </p>

            @if ($image->features)

                <p>
                    <strong>Jumlah fitur:</strong>
                    {{ count($image->features) }}
                </p>

                <p>
                    <strong>10 fitur pertama:</strong>
                </p>

                <code>
                    {{ implode(', ', array_slice($image->features, 0, 10)) }} ...
                </code>

            @else

                <p>
                    Fitur belum diekstrak. Klik "Reindex Fitur" di halaman daftar.
                </p>

            @endif

            <a href="{{ route('images.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

@endsection
