<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\CorrectiveAction;
use App\Models\DefectFinding;
use App\Models\Facility;
use App\Models\ImageEvidence;
use App\Models\InspectionProject;
use App\Models\InspectionRecord;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Kishore Vithurshan',
            'email' => 'admin@zorviga.net',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'facility_name' => 'Anuradhapura HQ',
        ]);

        $manager = User::create([
            'name' => 'Amaya Perera',
            'email' => 'manager@zorviga.net',
            'password' => Hash::make('password'),
            'role' => 'quality_manager',
            'facility_name' => 'Anuradhapura Precision Plant',
        ]);

        $reviewer = User::create([
            'name' => 'Daniel Chen',
            'email' => 'reviewer@zorviga.net',
            'password' => Hash::make('password'),
            'role' => 'reviewer',
            'facility_name' => 'San Francisco Vision Lab',
        ]);

        $inspector = User::create([
            'name' => 'Kasun Silva',
            'email' => 'inspector@zorviga.net',
            'password' => Hash::make('password'),
            'role' => 'inspector',
            'facility_name' => 'Anuradhapura Precision Plant',
        ]);

        $facSl1 = Facility::create([
            'code' => 'FAC-SL-01',
            'name' => 'Anuradhapura Precision Plant',
            'location' => 'Anuradhapura, Sri Lanka',
        ]);

        $facUs1 = Facility::create([
            'code' => 'FAC-US-01',
            'name' => 'San Francisco Vision Lab',
            'location' => 'San Francisco, CA, USA',
        ]);

        $facSl2 = Facility::create([
            'code' => 'FAC-SL-02',
            'name' => 'Kandy Assembly Center',
            'location' => 'Kandy, Sri Lanka',
        ]);

        $prod1 = Product::create(['sku' => 'ZV-ECU-402', 'name' => 'Automotive ECU Control Board', 'category' => 'Electronics']);
        $prod2 = Product::create(['sku' => 'ZV-TRB-118', 'name' => 'Aerospace Turbine Housing', 'category' => 'CNC Machined']);
        $prod3 = Product::create(['sku' => 'ZV-VLV-209', 'name' => 'Precision Valve Flange', 'category' => 'Hydraulics']);
        $prod4 = Product::create(['sku' => 'ZV-OPT-880', 'name' => 'Optical Sensor Module', 'category' => 'Optics']);

        $proj1 = InspectionProject::create([
            'project_code' => 'PRJ-2026-001',
            'name' => 'Q4 ECU Solder & Surface Audit',
            'facility_id' => $facSl1->id,
            'product_id' => $prod1->id,
            'production_line' => 'Line A-04',
            'batch_number' => 'BTH-2026-041',
            'criteria' => 'Zero solder bridging, pin alignment within 0.05mm tolerance, no micro-fractures.',
            'status' => 'active',
            'owner_id' => $manager->id,
        ]);

        $proj2 = InspectionProject::create([
            'project_code' => 'PRJ-2026-002',
            'name' => 'Turbine Housing Finish Verification',
            'facility_id' => $facUs1->id,
            'product_id' => $prod2->id,
            'production_line' => 'CNC Cell B-02',
            'batch_number' => 'BTH-2026-089',
            'criteria' => 'Surface roughness Ra <= 0.8um, zero hairline cracks on mounting flange.',
            'status' => 'active',
            'owner_id' => $reviewer->id,
        ]);

        $proj3 = InspectionProject::create([
            'project_code' => 'PRJ-2026-003',
            'name' => 'Valve Flange Coating Inspection',
            'facility_id' => $facSl2->id,
            'product_id' => $prod3->id,
            'production_line' => 'Line C-01',
            'batch_number' => 'BTH-2026-104',
            'criteria' => 'Uniform anodized coating, zero pitting or edge burrs.',
            'status' => 'active',
            'owner_id' => $manager->id,
        ]);

        $proj4 = InspectionProject::create([
            'project_code' => 'PRJ-2026-004',
            'name' => 'Optical Sensor Lens Alignment',
            'facility_id' => $facUs1->id,
            'product_id' => $prod4->id,
            'production_line' => 'Cleanroom D-03',
            'batch_number' => 'BTH-2026-112',
            'criteria' => 'Dust-free optical glass, housing seal integrity 100%.',
            'status' => 'completed',
            'owner_id' => $admin->id,
        ]);

        $records = [
            ['REC-1001', $proj1->id, $inspector->id, $reviewer->id, now()->subDays(5), 'passed', 'All 48 units passed optical solder verification.'],
            ['REC-1002', $proj1->id, $inspector->id, $reviewer->id, now()->subDays(4), 'rejected', 'Detected solder bridge on U12 pin array.'],
            ['REC-1003', $proj2->id, $inspector->id, $reviewer->id, now()->subDays(3), 'rejected', 'Hairline surface scratch observed on flange rim.'],
            ['REC-1004', $proj2->id, $inspector->id, null, now()->subDays(2), 'pending_review', 'Awaiting QA reviewer sign-off on macro scan.'],
            ['REC-1005', $proj3->id, $inspector->id, $reviewer->id, now()->subDays(2), 'passed', 'Coating uniformity verified across batch sample.'],
            ['REC-1006', $proj3->id, $inspector->id, null, now()->subDay(), 'pending_review', 'Minor edge discoloration flagged for secondary review.'],
            ['REC-1007', $proj4->id, $inspector->id, $reviewer->id, now()->subHours(18), 'passed', 'Cleanroom lens alignment within spec.'],
            ['REC-1008', $proj1->id, $inspector->id, $reviewer->id, now()->subHours(6), 'passed', 'Post-rework batch re-inspection passed.'],
        ];

        $createdRecords = [];
        foreach ($records as $r) {
            $createdRecords[$r[0]] = InspectionRecord::create([
                'record_code' => $r[0],
                'project_id' => $r[1],
                'inspector_id' => $r[2],
                'reviewer_id' => $r[3],
                'inspected_at' => $r[4],
                'outcome' => $r[5],
                'notes' => $r[6],
            ]);
        }

        ImageEvidence::create([
            'inspection_record_id' => $createdRecords['REC-1001']->id,
            'title' => 'ECU Array Top-Down Optical Scan',
            'file_path' => 'images/hero-inspection.jpg',
            'category' => 'solder_joint',
            'captured_at' => now()->subDays(5),
            'uploaded_by' => $inspector->id,
        ]);

        ImageEvidence::create([
            'inspection_record_id' => $createdRecords['REC-1003']->id,
            'title' => 'Turbine Flange Macro Ring-Light Capture',
            'file_path' => 'images/defect-evidence.jpg',
            'category' => 'surface_finish',
            'captured_at' => now()->subDays(3),
            'uploaded_by' => $inspector->id,
        ]);

        ImageEvidence::create([
            'inspection_record_id' => $createdRecords['REC-1004']->id,
            'title' => 'CNC Cell Station Collaboration Review',
            'file_path' => 'images/about-workspace.jpg',
            'category' => 'dimensional',
            'captured_at' => now()->subDays(2),
            'uploaded_by' => $manager->id,
        ]);

        ImageEvidence::create([
            'inspection_record_id' => $createdRecords['REC-1007']->id,
            'title' => 'High-Speed Gantry Camera Alignment',
            'file_path' => 'images/nvidia-edge-vision.jpg',
            'category' => 'optical_seal',
            'captured_at' => now()->subHours(18),
            'uploaded_by' => $reviewer->id,
        ]);

        $def1 = DefectFinding::create([
            'inspection_record_id' => $createdRecords['REC-1002']->id,
            'category' => 'Solder Bridging',
            'severity' => 'critical',
            'description' => 'Adjacent pins on IC U12 bridged during reflow pass.',
            'review_decision' => 'rejected',
            'reviewer_comment' => 'Hold batch sub-lot and recalibrate stencil paste volume.',
            'reviewed_by' => $reviewer->id,
        ]);

        $def2 = DefectFinding::create([
            'inspection_record_id' => $createdRecords['REC-1003']->id,
            'category' => 'Surface Scratch',
            'severity' => 'major',
            'description' => '0.4mm hairline scratch across outer sealing flange.',
            'review_decision' => 'rejected',
            'reviewer_comment' => 'Requires CNC toolpath burr check before next run.',
            'reviewed_by' => $reviewer->id,
        ]);

        $def3 = DefectFinding::create([
            'inspection_record_id' => $createdRecords['REC-1006']->id,
            'category' => 'Coating Discoloration',
            'severity' => 'minor',
            'description' => 'Slight anodize tint variation near mounting bore.',
            'review_decision' => 'open',
            'reviewer_comment' => null,
            'reviewed_by' => null,
        ]);

        $def4 = DefectFinding::create([
            'inspection_record_id' => $createdRecords['REC-1004']->id,
            'category' => 'Edge Burr',
            'severity' => 'major',
            'description' => 'Micro-burr detected along chamfered inner edge.',
            'review_decision' => 'open',
            'reviewer_comment' => null,
            'reviewed_by' => null,
        ]);

        CorrectiveAction::create([
            'defect_finding_id' => $def1->id,
            'title' => 'Recalibrate Reflow Stencil Printer on Line A-04',
            'responsible_team' => 'SMT Process Engineering',
            'due_date' => now()->addDays(3)->toDateString(),
            'status' => 'in_progress',
            'resolution_notes' => 'Squeegee pressure adjusted; test coupon pending verification.',
        ]);

        CorrectiveAction::create([
            'defect_finding_id' => $def2->id,
            'title' => 'Inspect & Replace Worn Finishing Endmill (Cell B-02)',
            'responsible_team' => 'CNC Tooling & Maintenance',
            'due_date' => now()->addDays(2)->toDateString(),
            'status' => 'open',
            'resolution_notes' => null,
        ]);

        CorrectiveAction::create([
            'defect_finding_id' => $def3->id,
            'title' => 'Audit Anodizing Bath Temperature Log',
            'responsible_team' => 'Surface Finishing QA',
            'due_date' => now()->subDay()->toDateString(),
            'status' => 'resolved',
            'resolution_notes' => 'Bath agitation valve cleaned; sample re-verified within tolerance.',
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'PROJECT_CREATED',
            'entity_type' => 'InspectionProject',
            'entity_id' => $proj1->id,
            'details' => 'Initialized Q4 ECU Solder & Surface Audit (BTH-2026-041).',
        ]);

        AuditLog::create([
            'user_id' => $reviewer->id,
            'action' => 'DEFECT_REVIEWED',
            'entity_type' => 'DefectFinding',
            'entity_id' => $def1->id,
            'details' => 'Marked Solder Bridging defect on REC-1002 as Critical / Rejected.',
        ]);

        AuditLog::create([
            'user_id' => $manager->id,
            'action' => 'CAPA_RESOLVED',
            'entity_type' => 'CorrectiveAction',
            'entity_id' => 3,
            'details' => 'Closed corrective action for Anodizing Bath Temperature Log.',
        ]);
    }
}
