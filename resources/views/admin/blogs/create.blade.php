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
            <textarea name="schema" class="form-control" rows="3" required placeholder="Paste JSON-LD schema here (e.g. { ... } or starting with <script type=&quot;application/ld+json&quot;>...)">{{ old('schema') }}</textarea>
            <small class="form-text text-muted">You can paste either raw JSON schema or schema wrapped in a &lt;script type="application/ld+json"&gt; tag.</small>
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

        {{-- FAQs Section --}}
        <hr class="my-4">
        <h4>Blog FAQs (Optional)</h4>
        <div id="faqs-container" class="mb-3">
            <div class="faq-item card p-3 mb-2" id="faq-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="font-weight-bold text-secondary">FAQ #1</label>
                    <button type="button" class="btn btn-danger btn-sm remove-faq-btn" onclick="removeFaq(0)" style="display:none;">Remove</button>
                </div>
                <div class="mb-2">
                    <input type="text" name="faqs[0][question]" class="form-control" placeholder="Question">
                </div>
                <div>
                    <textarea name="faqs[0][answer]" class="form-control" rows="2" placeholder="Answer"></textarea>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-secondary btn-sm mb-4" id="add-faq-btn">
            <i class="bi bi-plus-lg"></i> Add FAQ Question
        </button>

        {{-- FAQ Schema Configuration --}}
        <div class="card mb-4 border-info">
            <div class="card-header bg-info bg-opacity-10">
                <h5 class="mb-0"><i class="bi bi-code-slash me-2"></i>FAQ Schema Markup Settings</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="faq_schema_enabled" id="faq_schema_enabled" value="1" checked>
                        <label class="form-check-label" for="faq_schema_enabled">
                            <strong>Enable FAQ Schema (JSON-LD)</strong>
                        </label>
                    </div>
                    <small class="form-text text-muted">When enabled, FAQ structured data will be auto-generated from the FAQs above and injected into the blog page for SEO.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Custom FAQ Schema Override</strong> (Optional)</label>
                    <textarea name="faq_custom_schema" class="form-control font-monospace" rows="6" placeholder='Leave blank to auto-generate. Or paste custom JSON-LD schema here...' style="font-size: 13px;">{{ old('faq_custom_schema') }}</textarea>
                    <small class="form-text text-muted">If provided, this will replace the auto-generated FAQ schema entirely. Must be valid JSON-LD.</small>
                </div>
            </div>
        </div>

        <hr class="mb-4">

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

let faqCount = 1;
document.getElementById('add-faq-btn').addEventListener('click', function() {
    const container = document.getElementById('faqs-container');
    const newFaq = document.createElement('div');
    newFaq.className = 'faq-item card p-3 mb-2';
    newFaq.id = `faq-${faqCount}`;
    newFaq.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="font-weight-bold text-secondary">FAQ #${faqCount + 1}</label>
            <button type="button" class="btn btn-danger btn-sm remove-faq-btn" onclick="removeFaq(${faqCount})">Remove</button>
        </div>
        <div class="mb-2">
            <input type="text" name="faqs[${faqCount}][question]" class="form-control" placeholder="Question">
        </div>
        <div>
            <textarea name="faqs[${faqCount}][answer]" class="form-control" rows="2" placeholder="Answer"></textarea>
        </div>
    `;
    container.appendChild(newFaq);
    faqCount++;
    toggleRemoveButtons();
});

function removeFaq(index) {
    const item = document.getElementById(`faq-${index}`);
    if (item) {
        item.remove();
        reindexFaqs();
    }
}

function reindexFaqs() {
    const items = document.querySelectorAll('#faqs-container .faq-item');
    faqCount = 0;
    items.forEach((item, index) => {
        item.id = `faq-${index}`;
        item.querySelector('label').textContent = `FAQ #${index + 1}`;
        item.querySelector('.remove-faq-btn').setAttribute('onclick', `removeFaq(${index})`);
        item.querySelector('input').name = `faqs[${index}][question]`;
        item.querySelector('textarea').name = `faqs[${index}][answer]`;
        faqCount = index + 1;
    });
    toggleRemoveButtons();
}

function toggleRemoveButtons() {
    const buttons = document.querySelectorAll('#faqs-container .remove-faq-btn');
    const items = document.querySelectorAll('#faqs-container .faq-item');
    buttons.forEach((btn) => {
        if (items.length > 1) {
            btn.style.display = 'block';
        } else {
            btn.style.display = 'none';
        }
    });
}
</script>
@endpush
