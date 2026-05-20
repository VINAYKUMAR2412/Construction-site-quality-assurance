<?php
namespace App\Http\Controllers;

use App\Models\ConstructionUpdate;
use App\Models\ConstructionSite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConstructionUpdateController extends Controller
{
    public function index()
    {
        $updates = ConstructionUpdate::with('site')->orderBy('report_date','desc')->get();
        $totalUpdates = $updates->count();
        $avgQuality = $totalUpdates > 0 ? round($updates->avg('quality_rating') ?? 0, 1) : 0;
        $totalWorkers = $updates->sum('workers_count');
        $totalDefects = $updates->sum('defects_found');
        $latestUpdate = $updates->first();
        $statusCounts = $updates->groupBy('compliance_status')->map->count();
        return view('construction.dashboard', compact('updates','totalUpdates','avgQuality','totalWorkers','totalDefects','latestUpdate','statusCounts'));
    }

    public function create()
    {
        $sites = ConstructionSite::orderBy('name')->get();
        return view('construction.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'site_id'=>'nullable|exists:construction_sites,id',
            'site_name'=>'required|string|max:255',
            'report_date'=>'required|date',
            'weather'=>'nullable|string|max:50',
            'temperature'=>'nullable|integer|min:-50|max:60',
            'work_completed'=>'required|string',
            'progress_percentage'=>'required|integer|min:0|max:100',
            'workers_count'=>'required|integer|min:0',
            'equipment_used'=>'nullable|string',
            'materials_used'=>'nullable|string',
            'issues'=>'nullable|string',
            'safety_incidents'=>'nullable|integer|min:0',
            'supervisor_name'=>'required|string|max:255',
            'status'=>'required|in:on_track,delayed,ahead,halted',
            'notes'=>'nullable|string',
            'photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'qa_inspector_name'=>'nullable|string|max:255',
            'quality_rating'=>'nullable|integer|min:1|max:5',
            'defects_found'=>'nullable|integer|min:0',
            'inspections_passed'=>'nullable|integer|min:0',
            'inspections_failed'=>'nullable|integer|min:0',
            'compliance_status'=>'required|in:compliant,under_review,non_compliant',
            'qa_comments'=>'nullable|string',
        ]);
        if ($request->hasFile('photo')) $v['photo_path'] = $request->file('photo')->store('construction-photos','public');
        unset($v['photo']);
        $v['user_id'] = auth()->id();
        $update = ConstructionUpdate::create($v);
        
        // Dispatch the real-time event
        event(new \App\Events\ConstructionUpdateCreated($update));
        
        return redirect()->route('construction.index')->with('success','Daily update submitted!');
    }

    public function show(ConstructionUpdate $constructionUpdate)
    {
        return view('construction.show', ['update' => $constructionUpdate]);
    }

    public function edit(ConstructionUpdate $constructionUpdate)
    {
        $sites = ConstructionSite::orderBy('name')->get();
        return view('construction.edit', ['update'=>$constructionUpdate, 'sites'=>$sites]);
    }

    public function update(Request $request, ConstructionUpdate $constructionUpdate)
    {
        $v = $request->validate([
            'site_id'=>'nullable|exists:construction_sites,id',
            'site_name'=>'required|string|max:255',
            'report_date'=>'required|date',
            'weather'=>'nullable|string|max:50',
            'temperature'=>'nullable|integer|min:-50|max:60',
            'work_completed'=>'required|string',
            'progress_percentage'=>'required|integer|min:0|max:100',
            'workers_count'=>'required|integer|min:0',
            'equipment_used'=>'nullable|string',
            'materials_used'=>'nullable|string',
            'issues'=>'nullable|string',
            'safety_incidents'=>'nullable|integer|min:0',
            'supervisor_name'=>'required|string|max:255',
            'status'=>'required|in:on_track,delayed,ahead,halted',
            'notes'=>'nullable|string',
            'photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'qa_inspector_name'=>'nullable|string|max:255',
            'quality_rating'=>'nullable|integer|min:1|max:5',
            'defects_found'=>'nullable|integer|min:0',
            'inspections_passed'=>'nullable|integer|min:0',
            'inspections_failed'=>'nullable|integer|min:0',
            'compliance_status'=>'required|in:compliant,under_review,non_compliant',
            'qa_comments'=>'nullable|string',
        ]);
        if ($request->hasFile('photo')) {
            if ($constructionUpdate->photo_path) Storage::disk('public')->delete($constructionUpdate->photo_path);
            $v['photo_path'] = $request->file('photo')->store('construction-photos','public');
        }
        unset($v['photo']);
        $constructionUpdate->update($v);
        return redirect()->route('construction.show', $constructionUpdate)->with('success','Update saved!');
    }

    public function destroy(ConstructionUpdate $constructionUpdate)
    {
        if ($constructionUpdate->photo_path) Storage::disk('public')->delete($constructionUpdate->photo_path);
        $constructionUpdate->delete();
        return redirect()->route('construction.index')->with('success','Update deleted.');
    }
}
