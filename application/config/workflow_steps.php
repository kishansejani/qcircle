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
        $p1 = 'Phase 1 - Purchase & Material';
        $p2 = 'Phase 2 - Packing & Quality Control';
        $p3 = 'Phase 3 - Gamma Process';
        $p4 = 'Phase 4 - Invoice & Delivery';

        $s = array(
            wf_step($p1, 'Contract', 'Alind', 'Document', 'Contract Details'),
            wf_step($p1, 'Purchase [Material]', 'Alind', 'Document', 'Purchase Invoice / Details'),
            wf_step($p1, 'Transportation I [Material Source - Packing Station]', 'Dhaval'),
            wf_step($p1, 'Material [Quality]', 'Alind', 'Document', 'Quality Report'),
            wf_step($p1, 'Procuring Packaging Material', 'Dhaval', 'Document', 'Material Details'),
            wf_step($p1, 'Transportation II [Packaging Source - Packing Station]', 'Dhaval'),
            wf_step($p2, 'Packing', 'Dhaval', 'Document', 'Production Details'),
        );

        if ($retail)
        {
            $s[] = wf_step($p2, 'Pouch [Material Quality]', 'Dhaval', 'Document', 'Quality Check');
            $s[] = wf_step($p2, 'Pouch [Pouch Label - Material]', 'Dhaval', 'Document', 'Pouch Label Check');
            $s[] = wf_step($p2, 'Pouch [Box Label - Material]', 'Dhaval', 'Document', 'Box Label Check');
            $s[] = wf_step($p2, 'Pouch [Seal]', 'Dhaval', 'Document', 'Seal Check');
        }
        else
        {
            $s[] = wf_step($p2, 'Bag [Material Quality]', 'Dhaval', 'Document', 'Quality Check');
            $s[] = wf_step($p2, 'Bag [Label - Material]', 'Dhaval', 'Document', 'Label Check');
            $s[] = wf_step($p2, 'Bag [Seal]', 'Dhaval', 'Document', 'Seal Check');
        }

        $s[] = wf_step($p3, 'Transportation III [Packing Station - Gamma]', 'Dhaval');
        $s[] = wf_step($p3, 'Gamma', 'Dhaval', 'Document', 'Gamma Receipt / Proof');
        $s[] = wf_step($p3, 'Pouch [Fumigation Quality]', 'Dhaval', 'Document', 'Fumigation Quality');
        $s[] = wf_step($p4, 'Commercial Invoice', 'Alind', 'Document', 'Commercial Invoice PDF', 'Yes');
        $s[] = wf_step($p4, 'Transportation IV [Gamma - Customer]', 'Dhaval', 'Document', 'Delivery Proof');
        return $s;
    }
}

if ( ! function_exists('wf_build_export'))
{
    function wf_build_export($retail)
    {
        $p1 = 'Phase 1 - Purchase & Material';
        $p2 = 'Phase 2 - Packing & Quality Control';
        $p3 = 'Phase 3 - Container Booking & Gamma';
        $p4 = 'Phase 4 - Export Documentation & Stuffing';
        $p5 = 'Phase 5 - Shipping & Clearance';

        $s = array(
            wf_step($p1, 'Contract', 'Alind', 'Document', 'Contract Details'),
            wf_step($p1, 'Purchase [Material]', 'Alind', 'Document', 'Purchase Invoice / Details'),
            wf_step($p1, 'Transportation I [Material Source - Packing Station]', 'Dhaval'),
            wf_step($p1, 'Material [Quality]', 'Alind', 'Document', 'Quality Report'),
            wf_step($p1, 'Procuring Packaging Material', 'Dhaval', 'Document', 'Material Details'),
            wf_step($p1, 'Transportation II [Packaging Source - Packing Station]', 'Dhaval'),
            wf_step($p2, 'Packing', 'Dhaval', 'Document', 'Production Details'),
        );

        if ($retail)
        {
            $s[] = wf_step($p2, 'Pouch [Material Quality]', 'Dhaval', 'Document', 'Quality Check');
            $s[] = wf_step($p2, 'Pouch [Pouch Label - Material]', 'Dhaval', 'Document', 'Pouch Label Check');
            $s[] = wf_step($p2, 'Pouch [Box Label - Material]', 'Dhaval', 'Document', 'Box Label Check');
            $s[] = wf_step($p2, 'Pouch [Seal]', 'Dhaval', 'Document', 'Seal Check');
        }
        else
        {
            $s[] = wf_step($p2, 'Bag [Material Quality]', 'Dhaval', 'Document', 'Quality Check');
            $s[] = wf_step($p2, 'Bag [Label - Material]', 'Dhaval', 'Document', 'Label Check');
            $s[] = wf_step($p2, 'Bag [Seal]', 'Dhaval', 'Document', 'Seal Check');
        }

        $s[] = wf_step($p3, 'Container Booking', 'Alind', 'Document', 'Booking Copy');
        $s[] = wf_step($p3, 'Transportation III [Packing Station - Gamma]', 'Dhaval');
        $s[] = wf_step($p3, 'Gamma', 'Dhaval', 'Document', 'Gamma Receipt / Proof');
        $s[] = wf_step($p3, $retail ? 'Pouch [Fumigation Quality]' : 'Bag [Fumigation Quality]', 'Dhaval', 'Document', 'Fumigation Quality');
        $s[] = wf_step($p3, 'Commercial Invoice', 'Alind', 'Document', 'Commercial Invoice PDF', 'Yes');
        $s[] = wf_step($p3, 'Packing List', 'Alind', 'Document', 'Packing List PDF', 'Yes');
        $s[] = wf_step($p3, 'Container Lift', 'Alind', 'Document', 'Lift Proof');
        $s[] = wf_step($p3, 'Transportation IV [Container Station - Gamma]', 'Dhaval');
        $s[] = wf_step($p3, 'Dry Bag', 'Dhaval');
        $s[] = wf_step($p3, 'Plastic Liner', 'Dhaval');
        $s[] = wf_step($p4, $retail ? 'Shipping Bill Agent' : 'Shipping Bill - Agent', 'Alind', 'Document', 'Shipping Bill Copy', 'Yes');
        $s[] = wf_step($p4, 'Stuffing Report', 'Alind', 'Document', 'Stuffing Report', 'Yes');
        $s[] = wf_step($p4, 'Shipping Instruction', 'Alind', 'Document', 'SI Copy');
        $s[] = wf_step($p4, 'Container Stuffing', 'Dhaval');
        $s[] = wf_step($p4, 'Fumigation Certification', 'Alind', 'Document', 'Certificate Copy', 'Yes');
        $s[] = wf_step($p4, 'Origin Certificate', 'Alind', 'Document', 'COO Copy', 'Yes');
        $s[] = wf_step($p4, 'Phytosanitary Certification', 'Alind', 'Document', 'Phyto Certificate', 'Yes');
        $s[] = wf_step($p5, 'Transportation V [Gamma - Container Station]', 'Dhaval');
        $s[] = wf_step($p5, 'Form 13', 'Alind', 'Document', 'Form 13 Copy', 'Yes');
        $s[] = wf_step($p5, 'Clearing Agent [Hand Over]', 'Alind', 'Document', 'Handover Note');
        $s[] = wf_step($p5, 'Checklist - Agent', 'Alind', 'Document', 'Agent Checklist', 'Yes');
        $s[] = wf_step($p5, 'Draft Bill Loading - Agent', 'Alind', 'Document', 'Draft BL', 'Yes');
        $s[] = wf_step($p5, 'Payment I [Terminal Charges] - Agent', 'Sanket', 'Payment', 'Payment Receipt / UTR', 'Yes');
        $s[] = wf_step($p5, 'Final Bill Loading - Agent', 'Alind', 'Document', 'Final BL', 'Yes');
        $s[] = wf_step($p5, 'Arrival Notice - Agent', 'Alind', 'Document', 'Arrival Notice', 'Yes');
        $s[] = wf_step($p5, 'Payment II [Shipping Line] - Agent', 'Sanket', 'Payment', 'Payment Receipt / UTR', 'Yes');
        $s[] = wf_step($p5, 'Delivery Order - Agent', 'Alind', 'Document', 'DO Copy', 'Yes');
        return $s;
    }
}

if ( ! function_exists('wf_build_import'))
{
    function wf_build_import()
    {
        $p1 = 'Phase 1 - Contract & Exporter Documents';
        $p2 = 'Phase 2 - Importer Registrations & Compliance';
        $p3 = 'Phase 3 - Agent Clearance, Payments & Delivery';

        return array(
            wf_step($p1, 'Contract', 'Alind', 'Document', 'Contract Details'),
            wf_step($p1, 'Commercial Invoice [Exporter]', 'Alind', 'Document', 'Commercial Invoice', 'Yes'),
            wf_step($p1, 'Packing List [Exporter]', 'Alind', 'Document', 'Packing List', 'Yes'),
            wf_step($p1, 'Bill [Export]', 'Alind', 'Document', 'Bill of Export'),
            wf_step($p1, 'Origin Certificate [Exporter]', 'Alind', 'Document', 'Certificate of Origin', 'Yes'),
            wf_step($p1, 'Phytosanitary Certification [Exporter]', 'Alind', 'Document', 'Phytosanitary Certificate', 'Yes'),
            wf_step($p1, 'Fumigation Certification [Exporter]', 'Alind', 'Document', 'Fumigation Certificate', 'Yes'),
            wf_step($p1, 'Seaway Bill Loading [Exporter]', 'Alind', 'Document', 'Seaway Bill of Lading', 'Yes'),
            wf_step($p1, 'Least Developed Country Certification [Exporter]', 'Alind', 'Document', 'LDC Certificate'),
            wf_step($p2, 'Good Service Tax [Importer]', 'Alind', 'Document', 'GST Certificate'),
            wf_step($p2, 'Permanent Account Number [Importer]', 'Alind', 'Document', 'PAN Card'),
            wf_step($p2, 'Import Export Certificate [Importer]', 'Alind', 'Document', 'IEC Certificate'),
            wf_step($p2, 'Food Safety Standard India [Importer]', 'Alind', 'Document', 'FSSAI License'),
            wf_step($p2, 'Authorised Dealer Code [Importer]', 'Alind', 'Document', 'AD Code'),
            wf_step($p2, 'Agricultural Processed Food Products Export Development Authority [Importer]', 'Alind', 'Document', 'APEDA RCMC'),
            wf_step($p2, 'Extended Producer Responsibility [Importer]', 'Alind', 'Document', 'EPR Certificate'),
            wf_step($p3, 'Import General Manifest - Agent', 'Alind', 'Document', 'IGM Copy'),
            wf_step($p3, 'Bill Entry - Agent', 'Alind', 'Document', 'Bill of Entry', 'Yes'),
            wf_step($p3, 'Phytosanitary - Agent', 'Alind', 'Document', 'Phytosanitary Clearance'),
            wf_step($p3, 'Food Safety Standard India - Agent', 'Alind', 'Document', 'FSSAI Clearance'),
            wf_step($p3, 'Payment I [Shipping Line] - Agent', 'Alind', 'Payment', 'Payment Receipt / UTR', 'Yes'),
            wf_step($p3, 'Payment II [Clearing Agent] - Agent', 'Alind', 'Payment', 'Payment Receipt / UTR', 'Yes'),
            wf_step($p3, 'Payment III [Terminal] - Agent', 'Alind', 'Payment', 'Payment Receipt / UTR', 'Yes'),
            wf_step($p3, 'Out Charge - Agent', 'Alind', 'Document', 'Out of Charge Copy', 'Yes'),
            wf_step($p3, 'Transportation [Port - Packing Station]', 'Dhaval', 'Physical', 'Delivery Proof'),
        );
    }
}

$config['wf_modules'] = array(
    'RL' => array('code' => 'RL', 'name' => 'Retail Pack - Local', 'slug' => 'retail-pack-local', 'export' => FALSE, 'done_label' => 'LOCAL ORDER COMPLETED', 'steps' => wf_build_local(TRUE)),
    'BL' => array('code' => 'BL', 'name' => 'Bulk Pack - Local', 'slug' => 'bulk-pack-local', 'export' => FALSE, 'done_label' => 'LOCAL ORDER COMPLETED', 'steps' => wf_build_local(FALSE)),
    'RE' => array('code' => 'RE', 'name' => 'Retail Pack - Export', 'slug' => 'retail-pack-export', 'export' => TRUE, 'done_label' => 'EXPORT PROCESS COMPLETED', 'steps' => wf_build_export(TRUE)),
    'BE' => array('code' => 'BE', 'name' => 'Bulk Pack - Export', 'slug' => 'bulk-pack-export', 'export' => TRUE, 'done_label' => 'EXPORT PROCESS COMPLETED', 'steps' => wf_build_export(FALSE)),
    'IM' => array('code' => 'IM', 'name' => 'Import', 'slug' => 'import', 'export' => TRUE, 'done_label' => 'IMPORT PROCESS COMPLETED', 'steps' => wf_build_import()),
);
