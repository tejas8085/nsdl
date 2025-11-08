<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Api;
use App\Models\Scheme;

use App\Models\SchemeCommission;

class SetupController extends Controller
{
    /* =======================
     * API MANAGER
     * ======================= */

    // List APIs
    public function apiManager()
    {
        $apis = Api::all();
        return view('admin.setup.api-manager', compact('apis'));
    }

    // Store new API
    public function storeApi(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'required|string|max:255|unique:apis,code',
            'display_name' => 'required|string|max:255',
            'url'          => 'required|url',
            'token'        => 'required|string|max:255',
            'password'     => 'nullable|string|max:255',
            'optional_1'   => 'nullable|string|max:255',
            'optional_2'   => 'nullable|string|max:255',
            'optional_3'   => 'nullable|string|max:255',
        ]);

        Api::create($request->only([
            'name','code','display_name','url','token','password',
            'optional_1','optional_2','optional_3'
        ]));

        return redirect()->route('admin.setup.api-manager')
                         ->with('success', 'API added successfully.');
    }

    // Show edit form
    public function editApi($id)
    {
        $api = Api::findOrFail($id);
        return view('admin.setup.api-manager-edit', compact('api'));
    }

    // Update API
    public function updateApi(Request $request, $id)
    {
        $api = Api::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'required|string|max:255|unique:apis,code,'.$api->id,
            'display_name' => 'required|string|max:255',
            'url'          => 'required|url',
            'token'        => 'required|string|max:255',
            'password'     => 'nullable|string|max:255',
            'optional_1'   => 'nullable|string|max:255',
            'optional_2'   => 'nullable|string|max:255',
            'optional_3'   => 'nullable|string|max:255',
        ]);

        $api->update($request->only([
            'name','code','display_name','url','token','password',
            'optional_1','optional_2','optional_3'
        ]));

        return redirect()->route('admin.setup.api-manager')
                         ->with('success', 'API updated successfully.');
    }

    // Delete API
    public function destroyApi($id)
    {
        Api::findOrFail($id)->delete();
        return redirect()->route('admin.setup.api-manager')
                         ->with('success', 'API deleted successfully.');
    }


    /* =======================
     * SCHEME MANAGER
     * ======================= */

    public function schemeManager()
    {
        $schemes = Scheme::all();
        return view('admin.setup.scheme-manager', compact('schemes'));
    }

    public function storeScheme(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        Scheme::create($request->only(['name','category']));

        return redirect()->route('admin.setup.scheme-manager')
                         ->with('success', 'Scheme added successfully.');
    }

    public function editScheme($id)
    {
        $scheme = Scheme::findOrFail($id);
        return view('admin.setup.scheme-manager-edit', compact('scheme'));
    }

    public function updateScheme(Request $request, $id)
    {
        $scheme = Scheme::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        $scheme->update($request->only(['name','category']));

        return redirect()->route('admin.setup.scheme-manager')
                         ->with('success', 'Scheme updated successfully.');
    }

    public function destroyScheme($id)
    {
        Scheme::findOrFail($id)->delete();
        return redirect()->route('admin.setup.scheme-manager')
                         ->with('success', 'Scheme deleted successfully.');
    }


    public function viewSchemeCommissions($schemeId) {
    $scheme = Scheme::with('commissions')->findOrFail($schemeId);
    return view('admin.setup.scheme-commissions', compact('scheme'));
}

public function storeSchemeCommission(Request $request, $schemeId)
{
    $count = count($request->from_amount); // all arrays same length

    for ($i = 0; $i < $count; $i++) {
        if(empty($request->transaction_type[$i])) continue; // skip blanks

        SchemeCommission::create([
            'scheme_id'        => $schemeId,
            'transaction_type' => $request->transaction_type[$i],
            'from_amount'      => $request->from_amount[$i],
            'to_amount'        => $request->to_amount[$i],
            'commission_type'  => $request->commission_type[$i],
            'value'            => $request->value[$i],
        ]);
    }

    return back()->with('success','Commissions saved successfully');
}

}
