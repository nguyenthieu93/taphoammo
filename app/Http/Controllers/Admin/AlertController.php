<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::orderBy('id', 'desc')->paginate(20);

        return view('admin.alert.index', compact('alerts'));
    }

    public function create()
    {
        return view('admin.alert.create');
    }

    public function store(Request $request)
    {
        $is_active = $request->is_active ? true : false;
        $is_pin = $request->is_pin ? true : false;
        $site_id = 1;
        $request->merge([
            'is_active' => $is_active,
            'is_pin' => $is_pin,
            'site_id' => $site_id,
        ]);
        $alert = Alert::create($request->all());
        return redirect()->back()->with('success', 'Thêm thông báo thành công');
    }

    public function show($id)
    {
    }

    public function edit($id)
    {
        $alert = Alert::findOrFail($id);

        return view('admin.alert.edit', compact('alert'));
    }

    public function update(Request $request, $id)
    {
        $alert = Alert::findOrFail($id);
        $is_active = $request->is_active ? true : false;
        $is_pin = $request->is_pin ? true : false;
        $request->merge([
            'is_active' => $is_active,
            'is_pin' => $is_pin,
        ]);
        $alert->update($request->all());

        return redirect()->back()->with('success', 'Cập nhật thông báo thành công');
    }

    public function destroy($id)
    {
        $alert = Alert::findOrFail($id);
        $alert->delete();

        return redirect()->route('admin.alerts.index')->with('success', 'Xóa thông báo thành công');
    }
}
