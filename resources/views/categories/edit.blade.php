@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-800">
    <div class="px-8 py-6">
        <h2 class="text-2xl text-white mb-4">Edit Kategori</h2>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-white">Nama</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full px-3 py-2 rounded" required>
            </div>
            <div>
                <label class="block text-white">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full px-3 py-2 rounded" required>
            </div>
            <div>
                <label class="block text-white">Deskripsi</label>
                <textarea name="description" class="w-full px-3 py-2 rounded">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                <label class="ml-2 text-white">Aktif</label>
            </div>
            <div>
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('categories.index') }}" class="ml-4 text-gray-300 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
