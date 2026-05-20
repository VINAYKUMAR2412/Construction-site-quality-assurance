<?php
namespace App\Http\Controllers;

use App\Models\ConstructionSite;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $sites = ConstructionSite::with('updates')->orderBy('created_at','desc')->get();
        return view('sites.index', compact('sites'));
    }

    public function create()
    {
        return view('sites.create');
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name'=>'required|string|max:255',
            'location'=>'nullable|string|max:255',
            'client_name'=>'nullable|string|max:255',
            'start_date'=>'nullable|date',
            'expected_end_date'=>'nullable|date',
            'description'=>'nullable|string',
            'status'=>'required|in:active,completed,paused',
        ]);
        $v['user_id'] = auth()->id();
        ConstructionSite::create($v);
        return redirect()->route('sites.index')->with('success','Site added successfully.');
    }

    public function show(ConstructionSite $site)
    {
        $site->load('updates');
        $updates = $site->updates()->orderBy('report_date','desc')->get();
        return view('sites.show', compact('site','updates'));
    }

    public function destroy(ConstructionSite $site)
    {
        $site->delete();
        return redirect()->route('sites.index')->with('success','Site deleted.');
    }
}
