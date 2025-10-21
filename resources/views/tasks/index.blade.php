{{-- 
|--------------------------------------------------------------------------
| Tasks Data Page View
|--------------------------------------------------------------------------
| File ini merupakan tampilan (view) halaman pengelolaan data Tasks.
| Menggunakan Blade Component <x-layout> untuk mewarisi layout utama
| aplikasi (misalnya: sidebar, header, footer, CSS, dsb.).
|
| Fitur yang digunakan:
| - Proteksi CSRF dengan <meta name="csrf-token">
| - Server-side DataTables untuk listing task
| - AJAX CRUD untuk tambah, edit, lihat, dan hapus task
| - Modal form Bootstrap untuk create & edit
| - Menampilkan error validasi AJAX dengan alert
| - Komponen Bootstrap Icons & Font Awesome untuk ikon
--}}

<x-layout title="Tasks Data">
    {{-- CSRF Token untuk AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Table utama tasks --}}
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    {{-- Tombol tambah task --}}
                    <button id="btnCreate" class="btn btn-primary mb-3">Tambah Task</button>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive datatable-minimal">
                    <table class="table" id="data">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Form untuk Tambah/Edit Task --}}
    <div class="modal fade" id="ajaxModel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modelHeading"></h4>
                </div>
                <div class="modal-body">
                    {{-- Form AJAX --}}
                    <form id="taskForm" name="taskForm" class="form-horizontal">
                        <input type="hidden" name="user_id" id="id">
                        @csrf

                        {{-- Error message container --}}
                        <div class="alert alert-danger print-error-msg" style="display:none">
                            <ul></ul>
                        </div>

                        {{-- Input Title --}}
                        <div class="form-group">
                            <label for="title" class="col-sm-2 control-label">Title:</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Enter Title" maxlength="50">
                            </div>
                        </div>

                        {{-- Input Description --}}
                        <div class="form-group">
                            <label for="description" class="col-sm-2 control-label">Description:</label>
                            <div class="col-sm-12">
                                <textarea class="form-control" id="description" name="description"
                                    placeholder="Enter Description"></textarea>
                            </div>
                        </div>

                        {{-- Select Status --}}
                        <div class="form-group mt-3">
                            <label for="status" class="col-sm-2 control-label">Status:</label>
                            <div class="col-sm-12">
                                <select class="form-select" id="status" name="status" required>
                                    <option value="" disabled selected>Pilih Status</option>
                                    <option value="to-do">To Do</option>
                                    <option value="in-progress">In Progress</option>
                                    <option value="done">Done</option>
                                </select>
                            </div>
                        </div>

                        {{-- Tombol submit --}}
                        <div class="col-sm-offset-2 col-sm-10">
                            <button type="submit" class="btn btn-success mt-2" id="saveBtn" value="create">
                                <i class="fa fa-save"></i> Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal untuk Show Task --}}
    <div class="modal fade" id="showModel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modelHeading">
                        <i class="fa-regular fa-eye"></i> Show Task
                    </h4>
                </div>
                <div class="modal-body">
                    <p><strong>Title:</strong> <span class="show-title"></span></p>
                    <p><strong>Description:</strong> <span class="show-description"></span></p>
                    <p><strong>Status:</strong> <span class="show-status"></span></p>
                    <p><strong>User:</strong> <span class="show-user"></span></p>
                </div>
            </div>
        </div>
    </div>
</x-layout>

{{-- 🔹 Script AJAX & DataTables --}}
<script>
    $(function() {

        /*------------------------------------------
        --------------------------------------------
        Setup CSRF Token untuk AJAX
        --------------------------------------------
        --------------------------------------------*/
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        /*------------------------------------------
        --------------------------------------------
        Render DataTable server-side
        --------------------------------------------
        --------------------------------------------*/
        $(document).ready(function() {
            $('#data').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('tasks.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'title', name: 'title' },
                    { data: 'description', name: 'description' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        });

        /*------------------------------------------
        --------------------------------------------
        Open Create Task Modal
        --------------------------------------------
        --------------------------------------------*/
        $('#btnCreate').click(function() {
            $('#saveBtn').val("create-user");
            $('#id').val('');
            $('#taskForm').trigger("reset");
            $('#modelHeading').html("<i class='fa fa-plus'></i> Add New Task");
            $('#ajaxModel').modal('show');
        });

        /*------------------------------------------
        --------------------------------------------
        Open Show Task Modal
        --------------------------------------------
        --------------------------------------------*/
        $('body').on('click', '.showTasks', function() {
            var tasks_id = $(this).data('id');
            $.get("{{ route('tasks.index') }}" + '/' + tasks_id, function(data) {
                $('#showModel').modal('show');
                $('.show-title').text(data.title);
                $('.show-description').text(data.description);
                $('.show-status').text(data.status);
                $('.show-user').text(data.user_id);
            });
        });

        /*------------------------------------------
        --------------------------------------------
        Open Edit Task Modal
        --------------------------------------------
        --------------------------------------------*/
        $('body').on('click', '.editTasks', function() {
            var tasks_id = $(this).data('id');
            $.get("{{ route('tasks.index') }}" + '/' + tasks_id + '/edit', function(data) {
                $('#modelHeading').html("<i class='fa-regular fa-pen-to-square'></i> Edit Task");
                $('#saveBtn').val("edit-user");
                $('#ajaxModel').modal('show');
                $('#tasks_id').val(data.id);
                $('#title').val(data.title);
                $('#description').val(data.description);
                $('#status').val(data.status);
            });
        });

        /*------------------------------------------
        --------------------------------------------
        Submit Create/Edit Task Form via AJAX
        --------------------------------------------
        --------------------------------------------*/
        $('#taskForm').submit(function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $('#saveBtn').html('Sending...');

            $.ajax({
                type: 'POST',
                url: "{{ route('tasks.store') }}",
                data: formData,
                contentType: false,
                processData: false,
                success: (response) => {
                    $('#saveBtn').html('Submit');
                    $('#taskForm').trigger("reset");
                    $('#ajaxModel').modal('hide');
                    table.draw();
                },
                error: function(response) {
                    $('#saveBtn').html('Submit');
                    $('#taskForm').find(".print-error-msg").find("ul").html('');
                    $('#taskForm').find(".print-error-msg").css('display', 'block');
                    $.each(response.responseJSON.errors, function(key, value) {
                        $('#taskForm').find(".print-error-msg").find("ul").append('<li>' + value + '</li>');
                    });
                }
            });
        });

        /*------------------------------------------
        --------------------------------------------
        Delete Task via AJAX
        --------------------------------------------
        --------------------------------------------*/
        $('body').on('click', '.deleteTasks', function() {
            var tasks_id = $(this).data("id");
            confirm("Are You sure want to delete?");

            $.ajax({
                type: "DELETE",
                url: "{{ route('tasks.store') }}" + '/' + tasks_id,
                success: function(data) {
                    table.draw();
                },
                error: function(data) {
                    console.log('Error:', data);
                }
            });
        });

    });
</script>
