@extends('admin.layouts.app')

@section('title', 'ZENSOL-Edit Blog Management')

@section('content')

<div class="container mt-4">


  {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success" id="success-alert">{{ session('success') }}</div>
    @endif

      @if ($errors->any())
    <div class="alert alert-danger" id="success-alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif


    <h2>Edit Blog</h2>

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Meta Title --}}
        <div class="mb-3">
            <label>Meta Title</label>
            <input type="text" name="meta_title" class="form-control" 
                   value="{{ $blog->meta_title }}" required>
        </div>

        {{-- Meta Description --}}
        <div class="mb-3">
            <label>Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="3" required>{{ $blog->meta_description }}</textarea>
        </div>

        {{-- Meta Keywords --}}
        <div class="mb-3">
            <label>Meta Keywords</label>
            <textarea name="meta_keywords" class="form-control" rows="3" required>{{ $blog->meta_keywords }}</textarea>
        </div>

        {{-- Meta Schema --}}
        <div class="mb-3">
            <label>Meta Schema</label>
            <textarea name="schema" class="form-control" rows="3" required>{{ $blog->schema }}</textarea>
        </div>

        {{-- Title --}}
        <div class="mb-3">
            <label>Blog Page Title</label>
            <input type="text" name="title" class="form-control" 
                   value="{{ $blog->title }}" required>
        </div>

        {{-- Content --}}
        <div class="mb-3">
            <label>Content</label>
            <textarea class="rich-editor"  name="content" class="form-control" rows="6">{{ $blog->content }}</textarea>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $blog->description }}</textarea>
        </div>

        {{-- Related Articles --}}
        <div class="mb-3">
            <label>Related Articles</label>
            <textarea class="rich-editor" name="related_articles" class="form-control" rows="3">{{ $blog->related_articles }}</textarea>
        </div>

        {{-- Current Image --}}
        <div class="mb-3">
            <label>Current Image</label><br>
            @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->image_alt ?? $blog->title }}" width="200" height="150">
            @else
                <p>No image</p>
            @endif
        </div>

        {{-- New Image --}}
        <div class="mb-3">
            <label>Change Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        {{-- Image Alt Text --}}
        <div class="mb-3">
            <label>Image Alt Text</label>
            <input type="text" name="image_alt" class="form-control" value="{{ old('image_alt', $blog->image_alt) }}">
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="" disabled>Select Category</option>
                <option value="Artificial Intelligence" {{ old('category', $blog->category) == 'Artificial Intelligence' ? 'selected' : '' }}>Artificial Intelligence</option>
                <option value="Digital Marketing" {{ old('category', $blog->category) == 'Digital Marketing' ? 'selected' : '' }}>Digital Marketing</option>
                <option value="Software Development" {{ old('category', $blog->category) == 'Software Development' ? 'selected' : '' }}>Software Development</option>
            </select>
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ $blog->status == 1 ? 'selected' : '' }}>Published</option>
                <option value="0" {{ $blog->status == 0 ? 'selected' : '' }}>Draft</option>
            </select>
        </div>

        <button class="btn btn-success">Update Blog</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Back</a>

    </form>

</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>

<script>
document.querySelectorAll('.rich-editor').forEach((el) => {
    ClassicEditor
        .create(el)
        .catch(error => {
            console.error(error);
        });
});
</script>

@endsection