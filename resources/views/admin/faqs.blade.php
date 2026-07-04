@extends('admin.layouts.app')

@section('title', 'ZENSOL-FAQ Management')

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

    {{-- NAV TABS --}}
    <ul class="nav nav-tabs mb-4" id="faqTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="manage-tab" data-bs-toggle="tab" data-bs-target="#manage" type="button" role="tab" aria-controls="manage" aria-selected="true">
                <i class="bi bi-list-task me-1"></i> Manage FAQs
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="schema-tab" data-bs-toggle="tab" data-bs-target="#schema" type="button" role="tab" aria-controls="schema" aria-selected="false">
                <i class="bi bi-code-slash me-1"></i> FAQ Schema Markup
            </button>
        </li>
    </ul>

    <div class="tab-content" id="faqTabsContent">
        {{-- TAB 1: MANAGE FAQs --}}
        <div class="tab-pane fade show active" id="manage" role="tabpanel" aria-labelledby="manage-tab">
            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                 <input type="text" id="faqSearch" class="form-control" style="max-width:300px" placeholder="Search FAQs...">

                <select id="faqPageFilter" class="form-select" style="max-width:280px">
                    <option value="">All Pages</option>
                    @foreach($pages as $slug => $name)
                        <option value="{{ $slug }}">{{ $name }}</option>
                    @endforeach
                </select>

                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                    + Add New FAQ
                </button>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="card-body table-responsive">

                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Page</th>
                                <th>Category</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <th>Sort Order</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($faqs as $faq)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $faq->page }}</span></td>
                                <td><span class="badge bg-info text-dark">{{ $faq->category ?? 'N/A' }}</span></td>
                                <td>{{ \Illuminate\Support\Str::limit($faq->question, 40) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 40) }}</td>
                                <td>{{ $faq->sort_order }}</td>

                                <td class="d-flex gap-2">
                                    {{-- EDIT --}}
                                    <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            onclick="setEditData({{ json_encode($faq) }})">
                                        Edit
                                    </button>

                                    {{-- DELETE --}}
                                    <form action="{{ route('faqs.destroy', $faq->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this FAQ?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No FAQ records found 
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        {{-- TAB 2: SCHEMA MARKUP --}}
        <div class="tab-pane fade" id="schema" role="tabpanel" aria-labelledby="schema-tab">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Page Slug</th>
                                <th>Page Name</th>
                                <th>Schema Mode</th>
                                <th>Status</th>
                                <th width="240">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pages as $slug => $name)
                                @php
                                    $config = $schemaConfigs->get($slug);
                                    $isEnabled = $config ? $config->is_enabled : true;
                                    $isCustom = $config && !empty($config->custom_schema);
                                @endphp
                                <tr>
                                    <td><span class="badge bg-secondary">{{ $slug }}</span></td>
                                    <td><strong>{{ $name }}</strong></td>
                                    <td>
                                        @if(!$isEnabled)
                                            <span class="badge bg-danger">Disabled</span>
                                        @elseif($isCustom)
                                            <span class="badge bg-warning text-dark">Custom Override</span>
                                        @else
                                            <span class="badge bg-success">Auto-Generated</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($isEnabled)
                                            <span class="text-success"><i class="bi bi-patch-check-fill me-1"></i> Active</span>
                                        @else
                                            <span class="text-muted"><i class="bi bi-slash-circle me-1"></i> Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#schemaSettingsModal"
                                                    data-page="{{ $slug }}"
                                                    data-name="{{ $name }}"
                                                    data-enabled="{{ $isEnabled ? 1 : 0 }}"
                                                    data-custom="{{ $config?->custom_schema ?? '' }}"
                                                    onclick="setSchemaSettingsData(this)">
                                                Configure
                                            </button>
                                            
                                            <button class="btn btn-outline-info btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#schemaPreviewModal"
                                                    data-page="{{ $slug }}"
                                                    onclick='previewSchemaMarkup(this)'>
                                                Preview JSON-LD
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ================= CREATE MODAL ================= --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form method="POST" action="{{ route('faqs.store') }}">
                @csrf

                <div class="modal-header">
                    <h5>Create FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Page</label>
                        <input type="text" name="page" class="form-control" list="create-page-list" placeholder="Type or select a page..." required>
                        <datalist id="create-page-list">
                            @foreach($pages as $slug => $name)
                                <option value="{{ $slug }}">{{ $name }}</option>
                            @endforeach
                        </datalist>
                        <small class="form-text text-muted">Select from the list or type a custom page slug.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">No Category</option>
                            <option value="services">services</option>
                            <option value="process">process</option>
                            <option value="pricing">pricing</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <input type="text" name="question" class="form-control" placeholder="Enter question..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Answer (HTML allowed)</label>
                        <textarea name="answer" class="form-control" rows="5" placeholder="Enter answer (you can use HTML tag like <p>)..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0" required>
                    </div>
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
                @method('PUT')

                <div class="modal-header">
                    <h5>Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Page</label>
                        <input type="text" name="page" id="edit_page" class="form-control" list="edit-page-list" placeholder="Type or select a page..." required>
                        <datalist id="edit-page-list">
                            @foreach($pages as $slug => $name)
                                <option value="{{ $slug }}">{{ $name }}</option>
                            @endforeach
                        </datalist>
                        <small class="form-text text-muted">Select from the list or type a custom page slug.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" id="edit_category" class="form-select">
                            <option value="">No Category</option>
                            <option value="services">services</option>
                            <option value="process">process</option>
                            <option value="pricing">pricing</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <input type="text" name="question" id="edit_question" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Answer (HTML allowed)</label>
                        <textarea name="answer" id="edit_answer" class="form-control" rows="5" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" id="edit_sort_order" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>

</div>

{{-- ================= SCHEMA SETTINGS MODAL ================= --}}
<div class="modal fade" id="schemaSettingsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('faqs.schema.update') }}">
                @csrf
                <input type="hidden" name="page" id="schema_settings_page">
                
                <div class="modal-header">
                    <h5 class="modal-title">FAQ Schema Configuration - <span id="schema_page_title"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label d-block font-weight-bold">FAQ Schema Status</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_enabled" id="schema_status_enabled" value="1" checked>
                            <label class="form-check-label text-success font-weight-bold" for="schema_status_enabled">
                                <i class="bi bi-check-circle-fill me-1"></i> Enabled
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_enabled" id="schema_status_disabled" value="0">
                            <label class="form-check-label text-danger font-weight-bold" for="schema_status_disabled">
                                <i class="bi bi-x-circle-fill me-1"></i> Disabled
                            </label>
                        </div>
                        <div class="form-text mt-1 text-muted small">If disabled, no FAQ Schema JSON-LD will be injected into this page.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold font-weight-bold">Custom Schema Override (Optional)</label>
                        <textarea name="custom_schema" id="schema_settings_custom" class="form-control font-monospace" rows="10" placeholder='Leave blank to auto-generate schema based on page FAQs. Or paste custom JSON-LD schema starting with <script type="application/ld+json">...' style="font-family: monospace; font-size: 13px;"></textarea>
                        <div class="form-text mt-1 text-muted small">If you paste code here, it will be injected exactly as-is in place of the auto-generated FAQ schema. Make sure it is valid JSON-LD inside a script tag.</div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= SCHEMA PREVIEW MODAL ================= --}}
<div class="modal fade" id="schemaPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Schema Markup Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">This JSON-LD markup will be injected into the page's HTML structure for search engine optimization:</p>
                <pre class="bg-light p-3 rounded border" style="max-height: 400px; overflow-y: auto; text-align: left;"><code id="schemaPreviewContent" class="text-dark small" style="white-space: pre-wrap;"></code></pre>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary" onclick="copySchemaToClipboard()">Copy to Clipboard</button>
            </div>
        </div>
    </div>
</div>

{{-- ================= JS ================= --}}
<script>
const pageFaqs = @json($faqs->groupBy('page'));
const pageSchemaConfigs = @json($schemaConfigs);

function slugify(text) {
    if (!text) return '';
    return text
        .toString()
        .toLowerCase()
        .trim()
        .replace(/\s+/g, '-')           // Replace spaces with -
        .replace(/[^\w\-\/]+/g, '')     // Remove all non-word chars except - and /
        .replace(/\-\-+/g, '-')         // Replace multiple - with single -
        .replace(/^-+/, '')             // Trim - from start of text
        .replace(/-+$/, '');            // Trim - from end of text
}

function setEditData(faq) {
    let url = "{{ route('faqs.update', ':id') }}";
    url = url.replace(':id', faq.id);

    document.getElementById('editForm').action = url;

    document.getElementById('edit_page').value = faq.page ?? 'home';
    document.getElementById('edit_category').value = faq.category ?? '';
    document.getElementById('edit_question').value = faq.question ?? '';
    document.getElementById('edit_answer').value = faq.answer ?? '';
    document.getElementById('edit_sort_order').value = faq.sort_order ?? 0;
}

function setSchemaSettingsData(element) {
    const page = element.getAttribute('data-page');
    const name = element.getAttribute('data-name');
    const isEnabled = element.getAttribute('data-enabled') === '1';
    const customSchema = element.getAttribute('data-custom');

    document.getElementById('schema_settings_page').value = page;
    document.getElementById('schema_page_title').textContent = name;
    
    if (isEnabled) {
        document.getElementById('schema_status_enabled').checked = true;
    } else {
        document.getElementById('schema_status_disabled').checked = true;
    }
    
    document.getElementById('schema_settings_custom').value = customSchema || '';
}

function previewSchemaMarkup(element) {
    const slug = element.getAttribute('data-page');
    const config = pageSchemaConfigs[slug];
    const isEnabled = config ? config.is_enabled : true;
    const customSchema = config ? config.custom_schema : '';
    
    let previewText = '';
    
    if (!isEnabled) {
        previewText = '<!-- FAQ Schema is currently disabled for this page -->';
    } else if (customSchema && customSchema.trim() !== '') {
        previewText = customSchema;
    } else {
        // Auto-generate based on page FAQs (using normalized keys)
        const normalizedPageFaqs = {};
        for (const key in pageFaqs) {
            normalizedPageFaqs[slugify(key)] = pageFaqs[key];
        }
        const faqs = normalizedPageFaqs[slugify(slug)] || [];
        
        if (faqs.length === 0) {
            previewText = '<!-- No FAQs exist for this page. Please add FAQs to auto-generate the schema. -->';
        } else {
            const questions = [];
            faqs.forEach(faq => {
                // Clean Q: and A:
                const qClean = (faq.question || '').replace(/^Q:\s*/i, '');
                let aClean = (faq.answer || '').replace(/^(<p[^>]*>)?\s*A:\s*/i, '$1');
                
                // Strip HTML tags for schema text
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = aClean;
                const aCleanText = tempDiv.textContent || tempDiv.innerText || '';
                
                questions.push({
                    ["@" + "type"]: "Question",
                    "name": qClean,
                    "acceptedAnswer": {
                        ["@" + "type"]: "Answer",
                        "text": aCleanText.trim()
                    }
                });
            });
            
            const jsonSchema = {
                ["@" + "context"]: "https://schema.org",
                ["@" + "type"]: "FAQPage",
                "mainEntity": questions
            };
            
            previewText = '<script type="application/ld+json">\n' + JSON.stringify(jsonSchema, null, 2) + '\n<\/script>';
        }
    }
    
    document.getElementById('schemaPreviewContent').textContent = previewText;
}

function copySchemaToClipboard() {
    const text = document.getElementById('schemaPreviewContent').textContent;
    navigator.clipboard.writeText(text).then(() => {
        alert('Schema markup copied to clipboard!');
    }).catch(err => {
        alert('Failed to copy text: ' + err);
    });
}

// Auto dismiss after 3 seconds
setTimeout(() => {
    const alert = document.getElementById('success-alert');
    if (alert) {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
    }
}, 3000);

document.getElementById("faqSearch").addEventListener("keyup", function () {
    filterFaqTable();
});

document.getElementById("faqPageFilter").addEventListener("change", function () {
    filterFaqTable();
});

function filterFaqTable() {
    let searchValue = document.getElementById('faqSearch').value.toLowerCase();
    let pageFilter = document.getElementById('faqPageFilter').value;
    let rows = document.querySelectorAll("#manage table tbody tr");

    // Also pre-fill the create page modal input with the active page filter
    let createPageInput = document.querySelector('input[name="page"]');
    if (createPageInput) {
        createPageInput.value = pageFilter;
    }

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        let pageCell = row.querySelector('td:first-child');
        let pageText = pageCell ? pageCell.textContent.trim() : '';

        let matchSearch = !searchValue || text.includes(searchValue);
        let matchPage = !pageFilter || slugify(pageText) === slugify(pageFilter);

        row.style.display = (matchSearch && matchPage) ? '' : 'none';
    });
}

// Trigger initial filter on load if query param or default filter exists
document.addEventListener("DOMContentLoaded", function() {
    // Read from URL query param if present
    const urlParams = new URLSearchParams(window.location.search);
    const urlPage = urlParams.get('page');
    if (urlPage) {
        document.getElementById('faqPageFilter').value = urlPage;
    }
    filterFaqTable();
});
</script>

@endsection
