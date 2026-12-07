<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $allProjects = Project::with(['owner', 'pic', 'attendances'])->latest()->get();

        $stats = [
            'total_projects'    => $allProjects->count(),
            'average_progress'  => round($allProjects->avg('progress_percentage') ?? 0, 1),
            'on_track_count'    => $allProjects->where('status', 'On Track')->count(),
            'delayed_count'     => $allProjects->where('status', 'Delayed')->count(),
            'grouped_by_status' => $allProjects->groupBy('status'),
        ];

        $statusFilter = $request->query('status');
        $projects = $statusFilter
            ? $allProjects->filter(fn($item) => $item->status === $statusFilter)
            : $allProjects;

        $trashedProjects = Project::onlyTrashed()->get();

        return view('program.index', compact('projects', 'trashedProjects', 'stats', 'statusFilter'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'                   => 'required|string|max:30|unique:projects,code',
            'title'                  => 'required|string|min:5|max:255',
            'client_name'            => 'required|string|max:255',
            'location'               => 'required|string|max:255',
            'project_document'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'progress_percentage'    => 'required|numeric|min:0|max:100',
            'status'                 => 'required|in:On Track,Delayed,Final Stage',
            'start_date'             => 'required|date',
            'target_completion_date' => 'required|date|after_or_equal:start_date',
        ], [
            'code.required'                         => 'Kode proyek wajib diisi.',
            'code.unique'                           => 'Kode proyek sudah terdaftar.',
            'project_document.mimes'                => 'Dokumen proyek harus berformat PDF, JPG, atau PNG.',
            'project_document.max'                  => 'Ukuran dokumen maksimal 5MB.',
            'target_completion_date.after_or_equal' => 'Target selesai tidak boleh sebelum tanggal mulai.',
        ]);

        if ($request->hasFile('project_document')) {
            $validated['document_path'] = $request->file('project_document')->store('project_docs', 'public');
        }

        $validated['owner_user_id'] = 2;
        $validated['pic_user_id']   = 1;

        Project::create($validated);

        return redirect()->route('program.index')->with('success', 'Proyek baru & dokumen berhasil diunggah!');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('program.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'code'                   => 'required|string|max:30|unique:projects,code,' . $project->id,
            'title'                  => 'required|string|min:5|max:255',
            'client_name'            => 'required|string|max:255',
            'location'               => 'required|string|max:255',
            'progress_percentage'    => 'required|numeric|min:0|max:100',
            'status'                 => 'required|in:On Track,Delayed,Final Stage',
            'start_date'             => 'required|date',
            'target_completion_date' => 'required|date|after_or_equal:start_date',
        ]);

        $project->update($validated);

        return redirect()->route('program.index')->with('success', 'Data proyek "' . $project->title . '" berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('program.index')->with('success', 'Proyek diarsipkan (Soft Deleted).');
    }

    public function restore($id)
    {
        $project = Project::withTrashed()->findOrFail($id);
        $project->restore();

        return redirect()->route('program.index')->with('success', 'Proyek berhasil dipulihkan kembali!');
    }
}