<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CorrectiveAction;
use App\Models\DefectFinding;
use App\Models\Facility;
use App\Models\ImageEvidence;
use App\Models\InspectionProject;
use App\Models\InspectionRecord;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalInspections = InspectionRecord::count();
        $passedCount = InspectionRecord::where('outcome', 'passed')->count();
        $rejectedCount = InspectionRecord::where('outcome', 'rejected')->count();
        $pendingCount = InspectionRecord::where('outcome', 'pending_review')->count();
        $passRate = $totalInspections > 0 ? round(($passedCount / $totalInspections) * 100, 1) : 0;

        $activeProjects = InspectionProject::where('status', 'active')->count();
        $openDefects = DefectFinding::where('review_decision', 'open')->count();
        $pendingCapas = CorrectiveAction::whereIn('status', ['open', 'in_progress'])->count();
        $evidenceCount = ImageEvidence::count();

        $severityCounts = [
            'critical' => DefectFinding::where('severity', 'critical')->count(),
            'major' => DefectFinding::where('severity', 'major')->count(),
            'minor' => DefectFinding::where('severity', 'minor')->count(),
        ];

        $recentRecords = InspectionRecord::with(['project.facility', 'project.product', 'inspector', 'evidences', 'defects'])
            ->latest('inspected_at')
            ->take(6)
            ->get();

        $openActions = CorrectiveAction::with('defect.record')
            ->latest()
            ->take(5)
            ->get();

        $facilities = Facility::withCount('projects')->get();

        return view('dashboard.index', compact(
            'totalInspections',
            'passedCount',
            'rejectedCount',
            'pendingCount',
            'passRate',
            'activeProjects',
            'openDefects',
            'pendingCapas',
            'evidenceCount',
            'severityCounts',
            'recentRecords',
            'openActions',
            'facilities'
        ));
    }

    public function projects(): View
    {
        $projects = InspectionProject::with(['facility', 'product', 'owner'])
            ->withCount('records')
            ->latest()
            ->get();

        $facilities = Facility::all();
        $products = Product::all();

        return view('dashboard.projects', compact('projects', 'facilities', 'products'));
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'facility_id' => ['required', 'exists:facilities,id'],
            'product_id' => ['required', 'exists:products,id'],
            'production_line' => ['required', 'string', 'max:80'],
            'batch_number' => ['required', 'string', 'max:80'],
            'criteria' => ['required', 'string', 'max:1000'],
        ]);

        $project = InspectionProject::create([
            'project_code' => 'PRJ-' . date('Y') . '-' . str_pad((string) (InspectionProject::count() + 1), 3, '0', STR_PAD_LEFT),
            'name' => $data['name'],
            'facility_id' => $data['facility_id'],
            'product_id' => $data['product_id'],
            'production_line' => $data['production_line'],
            'batch_number' => $data['batch_number'],
            'criteria' => $data['criteria'],
            'status' => 'active',
            'owner_id' => Auth::id(),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'PROJECT_CREATED',
            'entity_type' => 'InspectionProject',
            'entity_id' => $project->id,
            'details' => "Created project {$project->project_code} ({$project->name}) for batch {$project->batch_number}.",
        ]);

        return back()->with('success', "Inspection project {$project->project_code} created.");
    }

    public function inspections(): View
    {
        $records = InspectionRecord::with(['project.facility', 'project.product', 'inspector', 'reviewer', 'evidences', 'defects'])
            ->latest('inspected_at')
            ->get();

        $projects = InspectionProject::orderBy('name')->get();

        return view('dashboard.inspections', compact('records', 'projects'));
    }

    public function storeInspection(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:inspection_projects,id'],
            'outcome' => ['required', 'in:passed,rejected,pending_review'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        $record = InspectionRecord::create([
            'record_code' => 'REC-' . (1001 + InspectionRecord::count()),
            'project_id' => $data['project_id'],
            'inspector_id' => Auth::id(),
            'reviewer_id' => $data['outcome'] === 'pending_review' ? null : Auth::id(),
            'inspected_at' => now(),
            'outcome' => $data['outcome'],
            'notes' => $data['notes'] ?? null,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'INSPECTION_RECORDED',
            'entity_type' => 'InspectionRecord',
            'entity_id' => $record->id,
            'details' => "Logged inspection {$record->record_code} with outcome {$record->outcome}.",
        ]);

        return back()->with('success', "Inspection record {$record->record_code} logged.");
    }

    public function updateInspectionOutcome(Request $request, InspectionRecord $record): RedirectResponse
    {
        $data = $request->validate([
            'outcome' => ['required', 'in:passed,rejected,pending_review'],
        ]);

        $record->update([
            'outcome' => $data['outcome'],
            'reviewer_id' => Auth::id(),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'INSPECTION_REVIEWED',
            'entity_type' => 'InspectionRecord',
            'entity_id' => $record->id,
            'details' => "Updated {$record->record_code} outcome to {$record->outcome}.",
        ]);

        return back()->with('success', "{$record->record_code} updated to " . str_replace('_', ' ', $record->outcome) . '.');
    }

    public function evidence(): View
    {
        $evidences = ImageEvidence::with(['record.project.product', 'uploader'])
            ->latest('captured_at')
            ->get();

        $records = InspectionRecord::with('project')->latest('inspected_at')->get();

        return view('dashboard.evidence', compact('evidences', 'records'));
    }

    public function storeEvidence(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'inspection_record_id' => ['required', 'exists:inspection_records,id'],
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:60'],
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('image')->store('evidence', 'public');

        $evidence = ImageEvidence::create([
            'inspection_record_id' => $data['inspection_record_id'],
            'title' => $data['title'],
            'file_path' => 'storage/' . $path,
            'category' => $data['category'],
            'captured_at' => now(),
            'uploaded_by' => Auth::id(),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'EVIDENCE_UPLOADED',
            'entity_type' => 'ImageEvidence',
            'entity_id' => $evidence->id,
            'details' => "Uploaded image evidence '{$evidence->title}' for inspection #{$evidence->inspection_record_id}.",
        ]);

        return back()->with('success', 'Image evidence uploaded and linked to inspection record.');
    }

    public function defects(): View
    {
        $defects = DefectFinding::with(['record.project', 'reviewer'])
            ->latest()
            ->get();

        $records = InspectionRecord::with('project')->latest('inspected_at')->get();

        return view('dashboard.defects', compact('defects', 'records'));
    }

    public function storeDefect(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'inspection_record_id' => ['required', 'exists:inspection_records,id'],
            'category' => ['required', 'string', 'max:100'],
            'severity' => ['required', 'in:critical,major,minor'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $defect = DefectFinding::create([
            'inspection_record_id' => $data['inspection_record_id'],
            'category' => $data['category'],
            'severity' => $data['severity'],
            'description' => $data['description'],
            'review_decision' => 'open',
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'DEFECT_LOGGED',
            'entity_type' => 'DefectFinding',
            'entity_id' => $defect->id,
            'details' => "Logged {$defect->severity} defect '{$defect->category}'.",
        ]);

        return back()->with('success', 'Defect finding recorded.');
    }

    public function reviewDefect(Request $request, DefectFinding $defect): RedirectResponse
    {
        $data = $request->validate([
            'review_decision' => ['required', 'in:open,accepted,rejected'],
            'reviewer_comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $defect->update([
            'review_decision' => $data['review_decision'],
            'reviewer_comment' => $data['reviewer_comment'] ?? $defect->reviewer_comment,
            'reviewed_by' => Auth::id(),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'DEFECT_REVIEWED',
            'entity_type' => 'DefectFinding',
            'entity_id' => $defect->id,
            'details' => "Updated defect #{$defect->id} review decision to {$defect->review_decision}.",
        ]);

        return back()->with('success', "Defect #{$defect->id} review updated.");
    }

    public function correctiveActions(): View
    {
        $actions = CorrectiveAction::with('defect.record.project')
            ->latest()
            ->get();

        $defects = DefectFinding::with('record')->latest()->get();

        return view('dashboard.corrective-actions', compact('actions', 'defects'));
    }

    public function storeCorrectiveAction(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'defect_finding_id' => ['required', 'exists:defect_findings,id'],
            'title' => ['required', 'string', 'max:180'],
            'responsible_team' => ['required', 'string', 'max:120'],
            'due_date' => ['required', 'date'],
        ]);

        $action = CorrectiveAction::create([
            'defect_finding_id' => $data['defect_finding_id'],
            'title' => $data['title'],
            'responsible_team' => $data['responsible_team'],
            'due_date' => $data['due_date'],
            'status' => 'open',
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CAPA_CREATED',
            'entity_type' => 'CorrectiveAction',
            'entity_id' => $action->id,
            'details' => "Assigned corrective action '{$action->title}' to {$action->responsible_team}.",
        ]);

        return back()->with('success', 'Corrective action assigned.');
    }

    public function updateCorrectiveAction(Request $request, CorrectiveAction $action): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved'],
            'resolution_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $action->update([
            'status' => $data['status'],
            'resolution_notes' => $data['resolution_notes'] ?? $action->resolution_notes,
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CAPA_UPDATED',
            'entity_type' => 'CorrectiveAction',
            'entity_id' => $action->id,
            'details' => "Updated corrective action #{$action->id} status to {$action->status}.",
        ]);

        return back()->with('success', "Corrective action #{$action->id} updated.");
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::with('user')->latest()->take(50)->get();

        return view('dashboard.audit-logs', compact('logs'));
    }

    public function exportReport(): StreamedResponse
    {
        $records = InspectionRecord::with(['project.facility', 'project.product', 'inspector', 'defects'])
            ->latest('inspected_at')
            ->get();

        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Record Code', 'Project', 'Batch', 'Facility', 'Product', 'Inspector', 'Outcome', 'Defects Count', 'Inspected At']);

            foreach ($records as $r) {
                fputcsv($out, [
                    $r->record_code,
                    $r->project?->name,
                    $r->project?->batch_number,
                    $r->project?->facility?->name,
                    $r->project?->product?->name,
                    $r->inspector?->name,
                    $r->outcome,
                    $r->defects->count(),
                    $r->inspected_at?->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, 'zorviga-quality-report.csv', ['Content-Type' => 'text/csv']);
    }
}
