@extends('admin.layouts.app')

@section('title', 'ZENSOL-Meta Management')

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

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
         <input type="text" id="seoSearch" class="form-control w-50" placeholder="Search SEO Meta...">

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            + Add New Meta
        </button>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Page</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Keywords</th>
                        <th>Schema</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($metas as $meta)
                    <tr>
                        <td> {{ \Illuminate\Support\Str::limit($meta->page_name, 10) }}</td>
                        <td> {{ \Illuminate\Support\Str::limit($meta->meta_title, 10) }}</td>
                        <td> {{ \Illuminate\Support\Str::limit($meta->meta_description, 10) }}</td>
                        <td> {{ \Illuminate\Support\Str::limit($meta->meta_keywords, 10) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($meta->schema, 40) }}</td>

                        <td class="d-flex gap-2">

                            {{-- EDIT --}}
                            <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal"
                                    onclick="setEditData({{ json_encode($meta) }})">
                                Edit
                            </button>

                            {{-- DELETE --}}
                            <form action="{{ route('seo-meta-tags.delete', $meta->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this meta?')">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No SEO Meta records found 
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

{{-- ================= CREATE MODAL ================= --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form method="POST" action="{{ route('seo-meta-tags.store') }}">
                @csrf

                <div class="modal-header">
                    <h5>Create Meta Tag</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="page_name" class="form-control mb-2" placeholder="Page Name" required>
                    <input type="text" name="meta_title" class="form-control mb-2" placeholder="Meta Title" required>
                    <input type="text" name="meta_description" class="form-control mb-2" placeholder="Meta Description">
                    <input type="text" name="meta_keywords" class="form-control mb-2" placeholder="Meta Keywords">
                    <textarea name="schema" class="form-control" placeholder="Schema JSON"></textarea>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Save</button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- ================= EDIT MODAL ================= --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="editForm" method="POST">
                @csrf
                @method('PUT') {{-- 🔥 IMPORTANT --}}

                <div class="modal-header">
                    <h5>Edit Meta Tag</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="text" name="page_name" id="edit_page_name" class="form-control mb-2" required>
                    <input type="text" name="meta_title" id="edit_meta_title" class="form-control mb-2" required>
                    <input type="text" name="meta_description" id="edit_meta_description" class="form-control mb-2">
                    <input type="text" name="meta_keywords" id="edit_meta_keywords" class="form-control mb-2">
                    <textarea name="schema" id="edit_schema" class="form-control"></textarea>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- ================= JS ================= --}}
<script>
function setEditData(meta) {

    let url = "{{ route('seo-meta-tags.update', ':id') }}";
    url = url.replace(':id', meta.id);

    document.getElementById('editForm').action = url;

    document.getElementById('edit_page_name').value = meta.page_name ?? '';
    document.getElementById('edit_meta_title').value = meta.meta_title ?? '';
    document.getElementById('edit_meta_description').value = meta.meta_description ?? '';
    document.getElementById('edit_meta_keywords').value = meta.meta_keywords ?? '';
    document.getElementById('edit_schema').value = meta.schema ?? '';
}

  // Auto dismiss after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                // Bootstrap 5 alert dispose
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 3000);

document.getElementById("seoSearch").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });
});

</script>

@endsection