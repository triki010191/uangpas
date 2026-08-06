@extends('layouts.app')

@section('content')
<div class="admin-page">
    <div class="admin-page-title">
        <div>
            <h1>Edit Role</h1>
            <p>Perbarui nama role dan permission yang melekat pada role ini.</p>
        </div>
        <a href="{{ route('roles.index') }}" class="btn btn-light font-weight-bold">Back to Roles</a>
    </div>

    <div class="card card-custom">
        <div class="card-body p-6 p-lg-8">
            <form method="POST" action="{{ route('roles.update', [$role->id]) }}" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label class="font-weight-bold" for="title">Title</label>
                    <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" id="title" value="{{ old('title', $role->title) }}" required>
                    @if($errors->has('title'))
                        <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="font-weight-bold" for="permissions">Permissions</label>
                    <div class="action-group mb-3">
                        <span class="btn btn-sm btn-light-primary font-weight-bold select-all">Select All</span>
                        <span class="btn btn-sm btn-light font-weight-bold deselect-all">Deselect All</span>
                    </div>
                    <select class="form-control select {{ $errors->has('permissions') ? 'is-invalid' : '' }}" name="permissions[]" id="permissions" multiple required>
                        @foreach($permissions as $id => $permissionTitle)
                            <option value="{{ $id }}" {{ (in_array($id, old('permissions', [])) || $role->permissions->contains($id)) ? 'selected' : '' }}>{{ $permissionTitle }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('permissions'))
                        <div class="invalid-feedback">{{ $errors->first('permissions') }}</div>
                    @endif
                    <span class="text-muted font-size-sm">Gunakan Cmd/Ctrl untuk memilih manual lebih dari satu permission.</span>
                </div>

                <div class="action-group mt-6">
                    <button class="btn btn-primary font-weight-bold" type="submit">Save Changes</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-light font-weight-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
    $(document).ready(function() {
        $('.select-all').click(function() {
            let $select = $(this).closest('.form-group').find('.select');
            $select.find('option').prop('selected', 'selected');
            $select.trigger('change');
        });

        $('.deselect-all').click(function() {
            let $select = $(this).closest('.form-group').find('.select');
            $select.find('option').prop('selected', '');
            $select.trigger('change');
        });
    });
</script>
@endsection
