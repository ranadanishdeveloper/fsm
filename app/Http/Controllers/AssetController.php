<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Notification;
use App\Models\ServicePart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage asset')) {
            if (\Auth::user()->type == 'client') {
                $assets = Asset::where('client_id', \Auth::user()->id)->orderBy('id', 'DESC')->get();
            } elseif (\Auth::user()->type == 'employee') {
                $assets = Asset::where('assign', \Auth::user()->id)->orderBy('id', 'DESC')->get();
            } else {
                $assets = Asset::where('parent_id', parentId())->orderBy('id', 'DESC')->get();
            }
            return view('asset.index', compact('assets'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function create()
    {
        $client = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $client->prepend(__('Select Client'), '');
        $users = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $users->prepend(__('Select User'), '');
        return view('asset.create', compact('client', 'users'));
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create asset')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'asset_number' => 'required',
                    'client_id' => 'required',
                    'giai' => 'required',
                    'order_date' => 'required',
                    'installation_date' => 'required',
                    'purchase_date' => 'required',
                    'assign' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $asset = new Asset();
            $asset->name = $request->name;
            $asset->asset_number = $request->asset_number;
            $asset->client_id = $request->client_id;
            $asset->giai = $request->giai;
            $asset->order_date = $request->order_date;
            $asset->installation_date = $request->installation_date;
            $asset->purchase_date = $request->purchase_date;
            $asset->warranty_expiration = !empty($request->warranty_expiration) ? $request->warranty_expiration : null;
            $asset->warranty_notes = !empty($request->warranty_notes) ? $request->warranty_notes : null;
            $asset->description = !empty($request->description) ? $request->description : null;
            $asset->assign = $request->assign;
            $asset->parent_id = parentId();
            $asset->save();


            return redirect()->route('asset.index')->with('success', __('Asset successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function show($id)
    {
        $asset = Asset::find(decrypt($id));
        return view('asset.show', compact('asset'));
    }

    public function edit($id)
    {
        $asset = Asset::find(decrypt($id));
        $client = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $client->prepend(__('Select Client'), '');
        $users = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $users->prepend(__('Select User'), '');
        return view('asset.edit', compact('asset', 'client', 'users'));
    }

    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit asset')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'asset_number' => 'required',
                    'client_id' => 'required',
                    'giai' => 'required',
                    'order_date' => 'required',
                    'installation_date' => 'required',
                    'purchase_date' => 'required',
                    'assign' => 'required'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $asset = Asset::find(decrypt($id));
            $asset->name = $request->name;
            $asset->asset_number = $request->asset_number;
            $asset->client_id = $request->client_id;
            $asset->giai = $request->giai;
            $asset->order_date = $request->order_date;
            $asset->installation_date = $request->installation_date;
            $asset->purchase_date = $request->purchase_date;
            $asset->warranty_expiration = !empty($request->warranty_expiration) ? $request->warranty_expiration : null;
            $asset->warranty_notes = !empty($request->warranty_notes) ? $request->warranty_notes : null;
            $asset->description = !empty($request->description) ? $request->description : null;
            $asset->assign = $request->assign;
            $asset->save();

            return redirect()->route('asset.index')->with('success', __('Asset successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete asset')) {
            $asset = Asset::find(decrypt($id));
            $asset->delete();
            return redirect()->route('asset.index')->with('success', __('Asset successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
