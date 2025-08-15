@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Suppliers</h3>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary my-3">Add New</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Address</th>
                <th>Province</th>
                <th>City</th>
                <th>Postcode</th>
                <th>Phone</th>
                <th>Fax</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suppliers as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->address }}</td>
                    <td>{{ $item->province }}</td>
                    <td>{{ $item->city }}</td>
                    <td>{{ $item->postcode }}</td>
                    <td>{{ $item->phone }}</td>
                    <td>{{ $item->fax }}</td>
                    <td>
                        <a href="{{ route('suppliers.show', $item->id) }}" class="btn btn-info btn-sm">Show</a>
                        <a href="{{ route('suppliers.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <button type="button" onclick="handleDelete('{{ $item->id }}')" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<form id="form-delete" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function handleDelete(id) {
    Swal.fire({
        title: "Apakah kamu yakin?",
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#dc3545",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal"
    }).then((result) => {
        if (result.isConfirmed) {
            var form = document.getElementById('form-delete');
            form.setAttribute('action','{{ url("/suppliers") }}/' + id);
            form.submit();
        }
    });
}
</script>
@endpush
