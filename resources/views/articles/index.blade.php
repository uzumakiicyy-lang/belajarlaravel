@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Articles</h3>

    <a href="{{ route('articles.create') }}" class="btn btn-primary my-3">Add new</a>
    <table class="table table-striper">
        <thead>
            <tr>
                <th>No</th>
                <th>tittle</th>
                <th>category</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($articles as $article )
                <tr>
                    <td>{{$loop->iteration}}</td>
                     <td>{{$article->tittle}}</td>
                      <td>{{$article->category->name}}</td>
                      <td>
                        <a href="{{ route ('articles.show', $article->id) }}" class="btn btn-sm btn-secondary">show</a>
                        <a href="{{ route ('articles.edit', $article->id) }}" class="btn btn-sm btn-primary">edit</a>
                        <a href="javascript:;" onclick="handleDelete('{{ $article->id }}')" class="btn btn-sm btn-danger">hapus</a>
                      </td>
                </tr>
            @endforeach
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
            form.setAttribute('action', '{{ url("/category") }}/' + id);
            form.submit();
        }
    });
}
</script>
@endpush
