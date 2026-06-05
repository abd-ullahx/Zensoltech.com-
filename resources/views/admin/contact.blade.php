@extends('admin.layouts.app') 

@section('title', 'ZENSOL-Contact Details')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">Contact Messages</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success" id="success-alert">
            {{ session('success') }}
        </div>
    @endif

<div class="row mb-3 g-2">

    {{-- SEARCH --}}
    <div class="col-md-4">
        <input type="text" id="searchInput" class="form-control" placeholder="Search name, email, service...">
    </div>

    {{-- STATUS FILTER --}}
    <div class="col-md-3">
        <select id="statusFilter" class="form-select">
            <option value="">All Status</option>
            <option value="new">New</option>
            <option value="read">Read</option>
            <option value="replied">Replied</option>
        </select>
    </div>

</div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
            <table class="table table-bordered table-hover" id="contactTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Service</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ Str::limit($contact->name, 6) }}</td>
                            <td>{{ Str::limit($contact->company, 6) }}</td>
                            <td>{{ Str::limit($contact->email, 5) }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>{{ Str::limit($contact->service, 5) }}</td>

                            <td>{{ Str::limit($contact->message, 10) }}</td>

                            {{-- Status --}}
                            <td class="text-nowrap">
                                @if($contact->status == 'new')
                                    <span class="badge bg-danger text-wrap small">New</span>
                                @elseif($contact->status == 'read')
                                    <span class="badge bg-warning text-dark text-wrap small">Read</span>
                                @else
                                    <span class="badge bg-success text-wrap small">Replied</span>
                                @endif
                            </td>

                            <td>{{ $contact->created_at->format('d M Y') }}</td>

                            {{-- Action --}}
                            <td>

                                {{-- VIEW BUTTON (MODAL) --}}
                                <button type="button" 
                                        class="btn btn-sm btn-primary mb-1  w-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewModal"
                                        onclick="showContact(
                                            '{{ $contact->name }}',
                                            '{{ $contact->company }}',
                                            '{{ $contact->email }}',
                                            '{{ $contact->phone }}',
                                            '{{ $contact->service }}',
                                            `{{ $contact->message }}`,
                                            '{{ $contact->status }}',
                                            '{{ $contact->created_at->format('d M Y') }}'
                                        )">
                                    View
                                </button>

                                {{-- STATUS UPDATE --}}
                                <form method="POST" action="{{ route('admin.contacts.status', $contact->id) }}">
                                    @csrf

                                    <select name="status" class="form-select form-select-sm mb-1">
                                        <option value="new" {{ $contact->status == 'new' ? 'selected' : '' }}>New</option>
                                        <option value="read" {{ $contact->status == 'read' ? 'selected' : '' }}>Read</option>
                                        <option value="replied" {{ $contact->status == 'replied' ? 'selected' : '' }}>Replied</option>
                                    </select>

                                    <button type="submit" class="btn btn-sm btn-success w-100 mb-1">
                                        Update
                                    </button>
                                </form>

                                <form action="{{ route('admin.contacts.delete', $contact->id) }}" 
                                    method="POST" 
                                    onsubmit="return confirm('Delete this message?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger w-100">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No messages found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

        </div>
        
    </div>

</div>

       {{-- PAGINATION (ADD HERE) --}}
        <div class="pagination-wrapper mt-4">
            {{ $contacts->links('pagination::bootstrap-5') }}
        </div>


{{-- ================= MODAL ================= --}}
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Contact Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <p><strong>Name:</strong> <span id="v-name"></span></p>
        <p><strong>Company:</strong> <span id="v-company"></span></p>
        <p><strong>Email:</strong> <span id="v-email"></span></p>
        <p><strong>Phone:</strong> <span id="v-phone"></span></p>
        <p><strong>Service:</strong> <span id="v-service"></span></p>

        <p><strong>Message:</strong></p>
        <div class="p-2 border bg-light" id="v-message"></div>

        <p><strong>Status:</strong> <span id="v-status"></span></p>
        <p><strong>Date:</strong> <span id="v-date"></span></p>

      </div>

    </div>
  </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
    function showContact(name, company, email, phone, service, message, status, date) {
    document.getElementById('v-name').innerText = name;
    document.getElementById('v-company').innerText = company;
    document.getElementById('v-email').innerText = email;
    document.getElementById('v-phone').innerText = phone;
    document.getElementById('v-service').innerText = service;
    document.getElementById('v-message').innerText = message;
    document.getElementById('v-status').innerText = status;
    document.getElementById('v-date').innerText = date;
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
        

   // SEARCH + FILTER
document.getElementById('searchInput').addEventListener('keyup', filterTable);
document.getElementById('statusFilter').addEventListener('change', filterTable);

function filterTable() {
    let search = document.getElementById('searchInput').value.toLowerCase();
    let status = document.getElementById('statusFilter').value.toLowerCase();

    let rows = document.querySelectorAll("#contactTable tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let rowStatus = row.querySelector("td:nth-child(8)")?.innerText.toLowerCase();

        let matchSearch = text.includes(search);
        let matchStatus = status === "" || rowStatus.includes(status);

        if (matchSearch && matchStatus) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
} 


</script>

@endsection