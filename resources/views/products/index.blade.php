@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Products</h3>

    <a href="{{ route('products.create') }}" class="btn btn-primary my-3">Add New</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Supplier</th>
                <th>Images</th>
                <th>Stock</th>
                <th>Unit</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Description</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if ($products->isEmpty())
                <tr>
                    <td colspan="10" class="text-center">Products is Empty</td>
                </tr>
            @else
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->suppliers->name ?? '-' }}</td>
                        <td>
                            @if($product->images)
                                <img src="{{ asset('storage/' . $product->images) }}" alt="{{ $product->name }}" width="50">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->unit }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->discount }}</td>
                        <td>{{ $product->description }}</td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-secondary">Show</a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <a href="javascript:;" onclick="handleDelete('{{ $product->id }}')" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>

<form action="" id="form-delete" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
function handleDelete(id) {
    Swal.fire({
        title: "Apakah kamu yakin?",
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#dc3545",
        cancelButtonColor: "#343a40",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal"
    }).then((result) => {
        if (result.isConfirmed) {
            var form = document.getElementById('form-delete');
            form.setAttribute('action', '{{ url("/products") }}/' + id);
            form.submit();
        }
    });
}
</script>
@endpush
