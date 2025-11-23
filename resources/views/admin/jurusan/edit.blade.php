@extends('layouts.app')
@section('title', 'Edit Jurusan')
@section('content')

<div class="container mt-5">
    <h2>Edit Jurusan</h2>
    <a href="{{ route('admin.jurusan.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama Jurusan</label>
            <input type="text" name="name" class="form-control" 
                   value="{{ old('name', $jurusan->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select name="category_id" class="form-control">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ old('category_id', $jurusan->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $jurusan->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar Jurusan</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @if($jurusan->image)
                <p class="mt-2">Gambar saat ini:</p>
                <img src="{{ asset('uploads/jurusan/'.$jurusan->image) }}" 
                     width="150" alt="{{ $jurusan->name }}" class="img-thumbnail">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

@endsection
