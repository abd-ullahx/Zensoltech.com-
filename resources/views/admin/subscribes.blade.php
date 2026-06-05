@extends('admin.layouts.app')
@section('title', 'ZENSOL-Subscribers List')

@section('content')

<div class="container mt-4">

    <h2>Subscribers List</h2>

    @if(session('success'))
        <div class="alert alert-success" id="success-alert">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($subscribers as $subscriber)
                <tr>
                    <td>{{ $subscriber->id }}</td>
                    <td>{{ $subscriber->email }}</td>
                    <td>{{ $subscriber->created_at->format('d M Y') }}</td>
                     <td>
                        <form action="{{ route('admin.subscribers.delete', $subscriber->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this subscriber?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No subscribers found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $subscribers->links('pagination::bootstrap-5') }}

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

