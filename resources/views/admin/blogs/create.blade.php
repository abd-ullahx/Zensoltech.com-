@extends('admin.layouts.app')

@section('title', 'ZENSOL-Create Blog Management')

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

    <h2>Create Blog</h2>

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

       {{-- Meta Title --}}
        <div class="mb-3">
            <label>Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}" required>

        </div>

        {{-- Meta Description --}}
        <div class="mb-3">
            <label>Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="3" required>{{ old('meta_description') }}</textarea>
        </div>

        {{-- Meta Keywords --}}
        <div class="mb-3">
            <label>Meta Keywords</label>
            <textarea name="meta_keywords" class="form-control" rows="3" required>{{ old('meta_keywords') }}</textarea>
        </div>

        {{-- Meta Schema --}}
        <div class="mb-3">
            <label>Meta Schema</label>
            <textarea name="schema" class="form-control" rows="3" required>{{ old('schema') }}</textarea>
        </div>



        {{-- Title --}}
        <div class="mb-3">
            <label>Blog Page Title</label>
            <input type="text" name="title" class="form-control"  value="{{ old('title') }}" required>
        </div>

 {{-- Description --}}
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="2"  required></textarea>
        </div>

        {{-- Content --}}
        <div class="mb-3">
            <label>Content</label>
            <textarea  class="rich-editor" name="content" class="form-control"></textarea>
        </div>

        {{-- Related Articles --}}
        <div class="mb-3">
            <label>Related Articles</label>
            <textarea  class="rich-editor"  name="related_articles" class="form-control"></textarea>
        </div>

        {{-- Image --}}
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        {{-- Image Alt Text --}}
        <div class="mb-3">
            <label>Image Alt Text</label>
            <input type="text" name="image_alt" class="form-control" value="{{ old('image_alt') }}">
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <option value="" disabled selected>Select Category</option>
                <option value="Artificial Intelligence" {{ old('category') == 'Artificial Intelligence' ? 'selected' : '' }}>Artificial Intelligence</option>
                <option value="Digital Marketing" {{ old('category') == 'Digital Marketing' ? 'selected' : '' }}>Digital Marketing</option>
                <option value="Software Development" {{ old('category') == 'Software Development' ? 'selected' : '' }}>Software Development</option>
            </select>
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1">Published</option>
                <option value="0">Draft</option>
            </select>
        </div>

        <button class="btn btn-primary">Save Blog</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Back</a>

    </form>

</div>
@endsection

@push('scripts')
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
@endpush

