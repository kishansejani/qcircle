<?php defined('BASEPATH') OR exit('No direct script access allowed');


$config['wf_units'] = array('Kg' => 'Kg', 'Ton' => 'Ton', 'Litre' => 'Litre', 'Bag' => 'Bag', 'Piece' => 'Piece');

if ( ! function_exists('wf_step'))
{
    function wf_step($phase, $name, $person, $kind = 'Physical', $doc = '', $required = 'No')
    {
        return array('phase' => $phase, 'name' => $name, 'person' => $person, 'kind' => $kind, 'doc' => $doc, 'required' => $required);
    }
}

if ( ! function_exists('wf_build_local'))
{
    function wf_build_local($retail)
    {
        $u = $retail ? 'Pouch' : 'Bag';
        $bug = $retail ? 'Pouch Bug' : 'Sample Bag - Bug';
        $p1 = 'Phase 1 - Purchase and Material';
        $p2 = 'Phase 2 - Packing and Quality Control';
        $p3 = 'Phase 3 - Gamma Process';
        $p4 = 'Phase 4 - Invoice and Local Delivery';
        $s = array(
            wf_step($p1, 'Purchase - Material', 'Alind', 'Document', 'Purchase Invoice / Purchase Details'),
            wf_step($p1, 'Transportation I - Material Source to Packing Station', 'Dhaval'),
            wf_step($p1, 'Material Quality Check', 'Alind', 'Document', 'Quality Report'),
            wf_step($p1, 'Packaging Material Procurement', 'Dhaval', 'Document', 'Material Details'),
            wf_step($p1, 'Transportation II - Packaging Source to Packing Station', 'Dhaval'),
            wf_step($p2, 'Packing', 'Dhaval', 'Document', 'Production Details'),
            wf_step($p2, $u . ' Against - Quality', 'Dhaval', 'Document', 'Quality Check'),
            wf_step($p2, $u . ' Against - Material', 'Dhaval', 'Document', 'Material Check'),
        );
        if ($retail) $s[] = wf_step($p2, $u . ' Against - Box', 'Dhaval', 'Document', 'Box Check');
        $s[] = wf_step($p2, $u . ' Against - Seal', 'Dhaval', 'Document', 'Seal Check');
        $s[] = wf_step($p3, 'Transportation III - Packing Station to Gamma', 'Dhaval');
        $s[] = wf_step($p3, 'Gamma Process', 'Dhaval', 'Document', 'Gamma Receipt / Process Proof');
        $s[] = wf_step($p3, $bug, 'Dhaval', 'Document', 'Bug / Defect Inspection');
        $s[] = wf_step($p4, 'Commercial Invoice', 'Alind', 'Document', 'Commercial Invoice PDF');
        $s[] = wf_step($p4, 'Transportation IV - Gamma to Customer', 'Dhaval', 'Document', 'Delivery Proof / Customer Receipt');
        return $s;
    }
}

if ( ! function_exists('wf_build_export'))
{
    function wf_build_export($retail)
    {
        $u = $retail ? 'Pouch' : 'Bag';
        $bug = $retail ? 'Pouch Bug' : 'Sample Bag - Bug';
        $p1 = 'Phase 1 - Purchase and Material';
        $p2 = 'Phase 2 - Packing and Quality Control';
        $p3 = 'Phase 3 - Container Booking and Gamma';
        $p4 = 'Phase 4 - Export Documentation and Stuffing';
        $p5 = 'Phase 5 - Shipping and Clearance';
        $s = array(
            wf_step($p1, 'Purchase - Material', 'Alind', 'Document', 'Purchase Invoice / Purchase Details'),
            wf_step($p1, 'Transportation I - Material Source to Packing Station', 'Dhaval'),
            wf_step($p1, 'Material Quality Check', 'Alind', 'Document', 'Quality Report'),
            wf_step($p1, 'Packaging Material Procurement', 'Dhaval', 'Document', 'Material Details'),
            wf_step($p1, 'Transportation II - Packaging Source to Packing Station', 'Dhaval'),
            wf_step($p2, 'Packing', 'Dhaval', 'Document', 'Production Details'),
            wf_step($p2, $u . ' Against - Quality', 'Dhaval', 'Document', 'Quality Check'),
            wf_step($p2, $u . ' Against - Material', 'Dhaval', 'Document', 'Material Check'),
        );
        if ($retail) $s[] = wf_step($p2, $u . ' Against - Box', 'Dhaval', 'Document', 'Box Check');
        $s[] = wf_step($p2, $u . ' Against - Seal', 'Dhaval', 'Document', 'Seal Check');
        $s[] = wf_step($p3, 'Container Booking', 'Alind', 'Document', 'Booking Copy');
        $s[] = wf_step($p3, 'Transportation III - Packing Station to Gamma', 'Dhaval');
        $s[] = wf_step($p3, 'Gamma Process', 'Dhaval', 'Document', 'Gamma Receipt / Process Proof');
        $s[] = wf_step($p3, $bug, 'Dhaval', 'Document', 'Bug / Defect Inspection');
        $s[] = wf_step($p3, 'Commercial Invoice', 'Alind', 'Document', 'Commercial Invoice PDF', 'Yes');
        $s[] = wf_step($p3, 'Packing List', 'Alind', 'Document', 'Packing List PDF', 'Yes');
        $s[] = wf_step($p3, 'Container Lift', 'Alind', 'Document', 'Lift Proof');
        $s[] = wf_step($p3, 'Transportation IV - Container Station to Gamma', 'Dhaval');
        $s[] = wf_step($p3, 'Dry Bag Arrangement', 'Dhaval');
        $s[] = wf_step($p3, 'Plastic Liner Arrangement', 'Dhaval');
        $s[] = wf_step($p4, 'Shipping Bill - Agent', 'Alind', 'Document', 'Shipping Bill Copy', 'Yes');
        $s[] = wf_step($p4, 'Stuffing Report', 'Alind', 'Document', 'Stuffing Report', 'Yes');
        $s[] = wf_step($p4, 'Shipping Instruction (SI)', 'Alind', 'Document', 'SI Copy');
        $s[] = wf_step($p4, 'Container Stuffing', 'Dhaval');
        $s[] = wf_step($p4, 'Fumigation Certificate', 'Alind', 'Document', 'Certificate Copy', 'Yes');
        $s[] = wf_step($p4, 'Certificate of Origin (COO)', 'Alind', 'Document', 'COO Copy', 'Yes');
        $s[] = wf_step($p4, 'Phytosanitary Certificate (Phyto)', 'Alind', 'Document', 'Phyto Certificate', 'Yes');
        $s[] = wf_step($p4, 'Transportation V - Gamma to Container Station', 'Dhaval');
        $s[] = wf_step($p5, 'Form 13', 'Alind', 'Document', 'Form 13 Copy', 'Yes');
        $s[] = wf_step($p5, 'Clearing Agent Handover', 'Alind', 'Document', 'Handover Note');
        $s[] = wf_step($p5, 'Checklist - Agent', 'Alind', 'Document', 'Agent Checklist', 'Yes');
        $s[] = wf_step($p5, 'Draft Bill of Lading - Agent', 'Alind', 'Document', 'Draft BL', 'Yes');
        $s[] = wf_step($p5, 'Payment I - Terminal Charges (Agent)', 'Sanket', 'Payment', 'Payment Receipt / UTR', 'Yes');
        $s[] = wf_step($p5, 'Final Bill of Lading - Agent', 'Alind', 'Document', 'Final BL', 'Yes');
        $s[] = wf_step($p5, $retail ? 'Arrival Notice at Destination - Agent' : 'Arrival Notice - Agent', 'Alind', 'Document', 'Arrival Notice', 'Yes');
        $s[] = wf_step($p5, 'Payment II - Shipping Line (Agent)', 'Sanket', 'Payment', 'Payment Receipt / UTR', 'Yes');
        $s[] = wf_step($p5, 'Delivery Order (DO) - Agent', 'Alind', 'Document', 'DO Copy', 'Yes');
        return $s;
    }
}

$config['wf_modules'] = array(
    'RL' => array('code' => 'RL', 'name' => 'Retail Pack - Local', 'slug' => 'retail-pack-local', 'export' => FALSE, 'done_label' => 'LOCAL ORDER COMPLETED', 'steps' => wf_build_local(TRUE)),
    'BL' => array('code' => 'BL', 'name' => 'Bulk Pack - Local', 'slug' => 'bulk-pack-local', 'export' => FALSE, 'done_label' => 'LOCAL ORDER COMPLETED', 'steps' => wf_build_local(FALSE)),
    'RE' => array('code' => 'RE', 'name' => 'Retail Pack - Export', 'slug' => 'retail-pack-export', 'export' => TRUE, 'done_label' => 'EXPORT PROCESS COMPLETED', 'steps' => wf_build_export(TRUE)),
    'BE' => array('code' => 'BE', 'name' => 'Bulk Pack - Export', 'slug' => 'bulk-pack-export', 'export' => TRUE, 'done_label' => 'EXPORT PROCESS COMPLETED', 'steps' => wf_build_export(FALSE)),
);
