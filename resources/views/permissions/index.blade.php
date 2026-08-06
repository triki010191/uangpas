@extends('layouts.app')
@section('content')
<div class="admin-page">
    @if (session('deleted'))
        <div class="alert alert-success">Permission has been deleted</div>
    @endif

    @if (session('created'))
        <div class="alert alert-success">Permission successfully created</div>
    @endif

    <div class="admin-page-title">
        <div>
            <h1>Permission Menu</h1>
            <p>Kelola daftar permission untuk akses menu dan fitur aplikasi.</p>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            @can('permission_create')
                <div class="card-toolbar">
                    <a class="btn btn-primary font-weight-bold" id="createTopup" href="{{ route('permissions.create') }}">Add Permission</a>
                </div>
            @endcan
        </div>
        <div class="card-body">
            <div class="table-responsive-lg">
                <table class="table table-admin table-hover datatable datatable-Permission">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th>Title</th>
                            <th>Action</th>
                            {{-- <th width="15%">Action</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.10.17/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript">
        $(function() {
            // alert('data');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var table = $('.datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('permissions.index') }}",
                order: [
                    [1, "asc"]
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    //   {data: 'rfc', name: 'rfc'},
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            $('body').on('click', '.deleteItem', function() {

                var id = $(this).data("id");
                if (!confirm("Are you sure want to delete this permission?")) {
                    return;
                }

                $.ajax({
                    type: "DELETE",
                    url: "{{ route('permissions.store') }}" + '/' + id,
                    success: function(data) {
                        table.draw();
                    },
                    error: function(data) {
                        console.log('Error:', data);
                    }
                });
            });
            //   tambah topup
            // $('#createTopup').click(function(e) {
            //     e.preventDefault();
            //     $('#btnSave').val("Add Topup");
            //     $('#topup_id').val('');
            //     $('#formTopup').trigger("reset");
            //     $('#modalHeader').html("Add Topup");
            //     $('#modalTopup').modal('show');
            // });

            // update topup
            // $('body').on('click', '.editItem', function () {
            //     var Item_id = $(this).data('id');
            //     $.get("" +'/' + Item_id +'/edit', function (data) {
            //         $('#modelHeading').html("Edit Item");
            //         $('#saveBtn').val("edit-user");
            //         $('#ajaxModel').modal('show');
            //         $('#Item_id').val(data.id);
            //         $('#name').val(data.name);
            //         $('#description').val(data.description);
            //     })
            // });

            // $('#btnSave').click(function(e) {
            //     e.preventDefault();
            //     $(this).html('Sending..');

            //     $.ajax({
            //         data: $('#formTopup').serialize(),
            //         url: "{{ route('topups.store') }}",
            //         type: "POST",
            //         dataType: 'json',
            //         success: function(data) {

            //             if ($.isEmptyObject(data.error)) {
            //                 $('#formTopup').trigger("reset");
            //                 $('#modalTopup').modal('hide');
            //                 table.draw();
            //                 // alert(data.success);
            //             } else {
            //                 console.log(data.error);
            //                 $(".print-error-msg").find("ul").html('');
            //                 $(".print-error-msg").css('display', 'block');
            //                 $.each(data.error, function(key, value) {
            //                     $(".print-error-msg").find("ul").append('<li>' + value +
            //                         '</li>');
            //                 });
            //             }

            //         },
            //         error: function(data) {
            //             console.log('Error:', data);
            //             // alert(3);
            //             // if (data.status === 422 ) {
            //             //     $('#BtnSave').html('Save Changes');
            //             //     var response = JSON.parse(data.responseText);
            //             //     var errorString = '<ul>';
            //             //     $.each(response.errors, function(key, value) {
            //             //         errorString += '<li>' + value + '</li>';
            //             //     });
            //             //     errorString += '</ul>';
            //             //     $(".alert ").html(errorString);
            //             // }

            //         }
            //     });
            // });




        });
    </script>
@endsection
