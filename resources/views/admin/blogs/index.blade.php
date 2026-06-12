@extends('admin.layouts.app')

@section('title', 'ZENSOL-Blog Management')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Blogs</h2>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
            + Create Blog
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" id="success-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Meta Title</th>
                    <th>Meta Desc</th>
                    <th>Meta Keywords</th>
                    <th>Meta Schema</th>
                    <th>Page Title</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Content</th>
                    <th>Related Articles</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($blogs as $blog)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" loading="lazy"
                                    width="60" height="60" style="object-fit: cover;">
                            @else
                                N/A
                            @endif
                        </td>

                        <td>{{ \Illuminate\Support\Str::limit($blog->meta_title, 3) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($blog->meta_description, 3) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($blog->meta_keywords, 3) }}</td> 
                        <td>{{ \Illuminate\Support\Str::limit($blog->schema, 3) }}</td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($blog->title , 3) }}
                        </td>

                        <td>
                            {{ $blog->category ?? 'N/A' }}
                        </td>

                        <td>{{ \Illuminate\Support\Str::limit($blog->description, 3) }}</td>
                
                        <td>{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 3) }}</td>
                    
                        <td>{{ \Illuminate\Support\Str::limit(strip_tags($blog->related_articles), 5) }}</td>

                        <td>  
                            {{ \Illuminate\Support\Str::limit($blog->slug, 5) }}
                        </td>

                        <td>
                            @if($blog->status)
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-warning">Draft</span>
                            @endif
                        </td>

                        <td>{{ $blog->created_at->format('d M Y') }}</td>

                        <td>
                            <div class="d-flex gap-1">
                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" 
                            class="btn btn-sm btn-info">
                                Edit
                            </a>

                            <form action="{{ route('admin.blogs.destroy', $blog->id) }}" 
                                method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="text-center">No blogs found</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

<script>

    // Auto dismiss after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                // Bootstrap 5 alert dispose
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 3000);

</script>

@endsection