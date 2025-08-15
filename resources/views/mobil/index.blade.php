@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Data Mobil</h3>
    <a href="{{ route('mobil.create') }}" class="btn btn-primary my-3">Data Mobil</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>merek</th>
                <th>tipe</th>
                <th>warna</th>
                <th>jumlah roda</th>
                <th>nomor mesin</th>
                <th>gambar</th>
                <th>aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mobil as $item)
                <tr>
                    <td>{{ $loop->iteration}}</td>
                    <td>{{ $item->merek}}</td>
                    <td>{{ $item->tipe}}</td>
                    <td>{{ $item->warna}}</td>
                    <td>{{ $item->jumlah_roda}}</td>
                    <td>{{ $item->nomor_mesin}}</td>
                    <td>{{ $item->gambar}}</td>
                    <td>
                        <a href="{{ route('mobil.show', $item->id) }}">Detail</a>
                        <a href="{{ route('mobil.edit', $item->id) }}">Edit</a>
                       <a href="javascript:;" onclick="handleDelete('{{ $item->id }}')" class="text-danger">Hapus</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<form action="" id="form-delete" method="POST">
@csrf
@method('DELETE')
</form>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
function handleDelete(id) {
    Swal.fire({
  title: "apakah kamu yakin?",
  text: "data yang dihapus tidak bisa dikembalikan!",
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#dc3545",
  cancelButtonColor: "#343a40",
  confirmButtonText: "Ya, hapus!",
  cancelButtonText: "Batal"
}).then((result) => {
  if (result.isConfirmed) {
    var form = document.getElementById('form-delete');
form.setAttribute('action','{{ url("/siswa") }}/' + id);
form.submit();
  }
});
}
</script>
@endpush