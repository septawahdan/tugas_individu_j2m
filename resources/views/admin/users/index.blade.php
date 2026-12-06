@extends('admin.template')

@section('title', 'Halaman User')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5>Data User</h5>

            <button type="button" class="btn btn-primary"
                data-bs-toggle="modal" data-bs-target="#modalAdd">
                Tambah Data
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="tb_user">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>{{ $user->address ?? '-' }}</td>
                        <td>{{ $user->role ?? '-' }}</td>
                        <td>
                            <button type="button"
                                class="btn btn-warning btn-sm btn-edit"
                                data-id="{{ $user->id }}"
                                data-name="{{ $user->name }}"
                                data-email="{{ $user->email }}"
                                data-phone="{{ $user->phone }}"
                                data-address="{{ $user->address }}"
                                data-role="{{ $user->role }}">
                                Edit
                            </button>

                            <button type="button"
                                class="btn btn-danger btn-sm btn-delete"
                                data-id="{{ $user->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>


<!-- MODAL TAMBAH USER -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="formAdd">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data User</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                            class="form-control" minlength="8" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address"
                            class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>

                    <button type="submit" class="btn btn-primary" id="btnSave">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- MODAL EDIT USER -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="formEdit">
                @csrf

                <input type="hidden" id="edit_id">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Data User</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" id="edit_name"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" id="edit_email"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" id="edit_password"
                            class="form-control" minlength="8">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti password.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" id="edit_phone"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea id="edit_address"
                            class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select id="edit_role" class="form-control">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>

                    <button type="submit" class="btn btn-warning" id="btnUpdate">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
$(function () {

    // DATATABLE
    if (!$.fn.DataTable.isDataTable('#tb_user')) {
        $('#tb_user').DataTable();
    }

    // TAMBAH USER
    $('#formAdd').on('submit', function (e) {
        e.preventDefault();

        let tombol = $('#btnSave');

        tombol.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: "{{ route('admin.users.store') }}",
            type: "POST",
            data: $(this).serialize(),

            success: function (response) {
                alert(response.message || 'User berhasil ditambahkan!');
                window.location.reload();
            },

            error: function (xhr) {
                let message = xhr.responseJSON?.message || 'Gagal menambahkan user.';

                if (xhr.responseJSON?.errors) {
                    message += '\n' + Object.values(xhr.responseJSON.errors).flat().join('\n');
                }

                alert(message);
            },

            complete: function () {
                tombol.prop('disabled', false).text('Simpan');
            }
        });
    });


    // MEMBUKA MODAL EDIT
    $('#tb_user').on('click', '.btn-edit', function () {

        let data = $(this).data();

        $('#edit_id').val(data.id);
        $('#edit_name').val(data.name);
        $('#edit_email').val(data.email);
        $('#edit_phone').val(data.phone || '');
        $('#edit_address').val(data.address || '');
        $('#edit_role').val(data.role || 'user');
        $('#edit_password').val('');

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEdit')
        ).show();
    });


    // UPDATE USER
    $('#formEdit').on('submit', function (e) {
        e.preventDefault();

        let id = $('#edit_id').val();
        let tombol = $('#btnUpdate');

        tombol.prop('disabled', true).text('Memperbarui...');

        let dataUser = {
            _token: "{{ csrf_token() }}",
            _method: "PUT",
            name: $('#edit_name').val(),
            email: $('#edit_email').val(),
            phone: $('#edit_phone').val(),
            address: $('#edit_address').val(),
            role: $('#edit_role').val()
        };

        if ($('#edit_password').val() !== '') {
            dataUser.password = $('#edit_password').val();
        }

        $.ajax({
            url: "{{ url('/admin/users') }}/" + id,
            type: "POST",
            data: dataUser,

            success: function (response) {
                alert(response.message || 'User berhasil diperbarui!');
                window.location.reload();
            },

            error: function (xhr) {
                let message = xhr.responseJSON?.message || 'Gagal memperbarui user.';

                if (xhr.responseJSON?.errors) {
                    message += '\n' + Object.values(xhr.responseJSON.errors).flat().join('\n');
                }

                alert(message);
            },

            complete: function () {
                tombol.prop('disabled', false).text('Update');
            }
        });
    });


    // HAPUS USER
    $('#tb_user').on('click', '.btn-delete', function () {

        let id = $(this).data('id');

        if (!confirm('Apakah kamu yakin ingin menghapus user ini?')) {
            return;
        }

        $.ajax({
            url: "{{ url('/admin/users') }}/" + id,
            type: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                _method: "DELETE"
            },

            success: function (response) {
                alert(response.message || 'User berhasil dihapus!');
                window.location.reload();
            },

            error: function (xhr) {
                alert(xhr.responseJSON?.message || 'Gagal menghapus user.');
            }
        });
    });

});
</script>
@endpush