<?php

namespace App\Http\Controllers;

use Gate;
// use App\Http\Requests\MassDestroyPermissionRequesst;
// use App\Http\Requests\StorePermissionRequest;
// use App\Http\Requests\UpdatePermissionRequest;
use App\Permission;
use Illuminate\Http\Request;
use yajra\Datatables\Datatables;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use Symfony\Component\HttpFoundation\Response;

class PermissionsController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('permission_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $permissions = Permission::all();
            return Datatables::of($permissions)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                   $btn = '<div class="action-group"><a href="'.  url('permissions/') . "/" . $row->id . "/edit"   . '" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Edit" class="edit btn btn-light-primary btn-sm font-weight-bold editItem">Edit</a>';

                   $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-light-danger btn-sm font-weight-bold deleteItem">Delete</a></div>';
                    return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('permissions.index');
    }

    public function create()
    {
        abort_if(Gate::denies('permission_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('permissions.create');
    }

    public function store(StorePermissionRequest $request)
    {
        $permission = Permission::create($request->all());

        return redirect()->route('permissions.index')->with('created', true);
    }

    public function edit(Permission $permission)
    {
        abort_if(Gate::denies('permission_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('permissions.edit', compact('permission'));
    }

    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
        $permission->update($request->all());

        return redirect()->route('permissions.index');
    }

    public function show(Permission $permission)
    {
        abort_if(Gate::denies('permission_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('permissions.show', compact('permission'));
    }

    public function destroy(Permission $permission)
    {
        abort_if(Gate::denies('permission_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $permission->delete();

        return response()->json(['deleted'=>'Item deleted successfully.']);
    }

    // public function massDestroy(MassDestroyPermissionRequest $request)
    // {
    //     Permission::whereIn('id', request('ids'))->delete();

    //     return response(null, Response::HTTP_NO_CONTENT);
    // }
}
