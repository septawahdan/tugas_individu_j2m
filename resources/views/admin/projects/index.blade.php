@extends('admin.template')

@section('title', 'Project Page')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5>Data Project</h5>

                    <div>
                        <a href="{{ route('admin.projects.pdf') }}"
                           class="btn btn-danger">
                            Export PDF
                        </a>

                        <a href="{{ route('admin.projects.create') }}"
                           class="btn btn-primary">
                            Tambah Data
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped w-100"
                           id="tb_project">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Teknologi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($projects as $index => $project)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    @if ($project->image)
                                        <img src="{{ asset('images/' . $project->image) }}"
                                             alt="{{ $project->title }}"
                                             style="width:80px; height:50px; object-fit:cover;">
                                    @else
                                        Tidak ada gambar
                                    @endif
                                </td>

                                <td>{{ $project->title }}</td>

                                <td>{{ $project->description }}</td>

                                <td>{{ $project->teknologi }}</td>

                                <td>{{ $project->status }}</td>

                                <td>
                                    <a href="{{ route('admin.projects.edit', $project->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="{{ route('admin.projects.pdf.single', $project->id) }}"
                                       class="btn btn-danger btn-sm">
                                        PDF
                                    </a>

                                    <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah data ini akan dihapus?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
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
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tb_project').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            searching: true,
            ordering: true,
            language: {
                search: "Search:",
                lengthMenu: "_MENU_ entries per page",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Previous",
                    next: "Next"
                }
            }
        });
    });
</script>
@endpush