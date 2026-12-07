
@extends('layouts.app')

@section('title', 'Daftar Gambar')

@section('content')

    <h3>Daftar Gambar</h3>

    <form action="{{ route('images.reindex') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-warning">
            Reindex Fitur
        </button>
    </form>

    <a href="{{ route('images.create') }}" class="btn btn-primary">
        + Tambah Gambar
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Status Fitur</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($images as $image)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            width="100"
                            alt="{{ $image->name }}"
                        >
                    </td>

                    <td>{{ $image->name }}</td>

                    <td>{{ $image->description }}</td>

                    <td>
                        @if ($image->features)
                            {{ count($image->features) }} fitur
                        @else
                            Belum ada
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('images.show', $image) }}"
                            class="btn btn-info">
                            Detail
                        </a>

                        <a href="{{ route('images.edit', $image) }}"
                            class="btn btn-warning">
                            Edit
                        </a>

                        <form
                            action="{{ route('images.destroy', $image) }}"
                            method="POST"
                            style="display: inline;"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada gambar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
