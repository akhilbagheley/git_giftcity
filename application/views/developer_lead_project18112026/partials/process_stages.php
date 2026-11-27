<?php
$dlpStages = array(
    'allotment' => array(
        'title' => 'Allotment', 'status' => 'Approved',
        'sections' => array(
            '1(a) Allotment' => array('RFP / Advertisement Ref. No.' => 'allotment_letter_number', 'Allottee (Developer / Co-Developer)' => 'allottee_name', 'Area Type' => 'area_type'),
            '1(b) LOA / PLOA' => array('Letter Type' => 'letter_type', 'LOA / PLOA No.' => 'loa_number', 'Issue Date' => 'loa_date', 'Issued By' => 'issued_by', 'Development Rights / BUA (sq m)' => 'development_rights_bua', 'Use of Building' => 'building_use', 'Approval Timeline' => 'approval_timeline', 'Completion Timeline' => 'completion_timeline', 'Co-Developer Agreement No. (SEZ only)' => 'co_developer_agreement_number', 'Co-Developer Agreement Date (SEZ only)' => 'co_developer_agreement_date'),
            '1(c) Building UDAS (UDAS - Arch)' => array('Date Received from GIFTCL' => 'udas_received_date', 'Building ID (Name / Block No. / Zone / Road)' => 'building_id', 'Max. Allowable BUA (sq m)' => 'max_allowable_bua', 'Footprint Area (sq m)' => 'footprint_area', 'Basement Area (sq m)' => 'basement_area', 'Max. Building Height (m)' => 'max_building_height', 'Streetscape Margins - Front / Rear / Side (m)' => 'streetscape_margins', 'Co-ordinates (Easting / Northing)' => 'coordinates', 'Guidelines received from GIFTCL' => 'guidelines'),
        ),
        'documents' => array('Payment Schedule for Development Rights', 'LOA / PLOA (true, attested copy)', 'Co-Developer Agreement with GIFT SEZ Ltd.', 'UDAS - Arch'),
        'section_documents' => array(
            '1(b) LOA / PLOA' => array('Payment Schedule for Development Rights', 'LOA / PLOA (true, attested copy)', 'Co-Developer Agreement with GIFT SEZ Ltd.'),
            '1(c) Building UDAS (UDAS - Arch)' => array('UDAS - Arch'),
        ),
    ),
    'dp-process' => array(
        'title' => 'DP Process', 'status' => 'Approved',
        'sections' => array(
            '2(a) Infra UDAS (UDAS - Infra)' => array('Date Received from GIFTCL' => 'infra_udas_received_date', 'Utility Tunnel - Top of Tunnel (m)' => 'utility_tunnel_top', 'Sewage Line IL (m)' => 'sewage_invert_level', 'Storm Water Pipe IL (m)' => 'storm_water_invert_level', 'Power Supply Trench' => 'power_supply_trench', 'Gas Corridor' => 'gas_corridor', 'Finished Road Level - FRL (m)' => 'finished_road_level', 'Average FGL (m)' => 'average_fgl', 'Tap-off Details' => 'tap_off_details', 'Ready Reckoners received' => 'ready_reckoners'),
            '2(b) Appointment of PCC (Structure & MEPF)' => array('PCC - Structural (Building & Facade)' => 'pcc_structural', 'PCC - MEPF & Fire Fighting' => 'pcc_mepf', 'Appointed by GIFTCL on' => 'pcc_appointment_date', 'Selection Basis' => 'pcc_selection_basis', 'PCC Fee incl. GST' => 'pcc_fee', 'GIFTCL Verification Charges - 10%' => 'verification_charges', 'Payment Transaction Ref.' => 'pcc_payment_reference', 'Payment Date' => 'pcc_payment_date'),
            '2(c) Pre-Construction Activities' => array('Architect (accredited)' => 'architect', 'Structural Design Consultant (accredited)' => 'structural_consultant', 'MEPF Design Consultant (accredited)' => 'mepf_consultant', 'Green Building Consultant (accredited)' => 'green_building_consultant', 'Project Management Consultant (accredited)' => 'project_management_consultant', 'Contractor' => 'contractor', 'Design Workshop Date(s) with GIFTCL' => 'design_workshop_date', 'ODAS Final (Positive) Report Date' => 'odas_report_date', 'Final BUA as per ODAS (sq m)' => 'approved_bua', 'Provisional Fire NOC No.' => 'fire_noc_number', 'Provisional Fire NOC Date' => 'fire_noc_date'),
            '2(d) DP Process' => array('Scrutiny Fee' => 'scrutiny_fee', 'Labour Cess' => 'labour_cess', 'Tree Deposit' => 'tree_deposit', 'Development Committee Meeting Date' => 'development_committee_date', 'DP No.' => 'dp_application_number', 'DP Issue Date' => 'dip_issue_date'),
        ),
        'documents' => array('UDAS - Infra', 'PCC Fee Demand Letter', 'Payment Receipt', 'Accreditation Certificates of Consultants', 'Workshop MoM / Design Finalisation', 'ODAS Final Scrutiny Report', 'Provisional Fire NOC', 'Development Permission Letter'),
        'section_documents' => array(
            '2(a) Infra UDAS (UDAS - Infra)' => array('UDAS - Infra'),
            '2(b) Appointment of PCC (Structure & MEPF)' => array('PCC Fee Demand Letter', 'Payment Receipt'),
            '2(c) Pre-Construction Activities' => array('Accreditation Certificates of Consultants', 'Workshop MoM / Design Finalisation', 'ODAS Final Scrutiny Report', 'Provisional Fire NOC'),
            '2(d) DP Process' => array('Development Permission Letter'),
        ),
        'checklists' => array('2(d) DP Process' => array('Application for Development Permission' => 'Form DP-A-01', 'Statement Formats - Area, Utility & Parking' => 'Form DP-A-02', 'Undertaking of Accredited Architect + COA' => 'Form DP-A-03', 'Undertaking of Accredited Structural Engineer' => 'Form DP-A-03', 'Developer Undertakings - Parking, Fire, EHS' => 'Annexures 1-8', 'Green Building Intent Report' => 'Annexure 4', 'Five sets of Approval Drawings' => 'Annexure 7', 'Agreement to Lease cum Development Agreement' => 'Attested copy', 'Payment Receipts - Scrutiny Fee, Labour Cess, Tree Deposit' => 'Demand note')),
    ),
    'cc-substructure' => array(
        'title' => 'CC - Substructure', 'status' => 'In review',
        'sections' => array(
            'CC Application - Sub-structure' => array(),
            '3.1 Foundation Only' => array('Foundation Slab Casting Intimation Date' => 'foundation_intimation_date'),
            '3.2 Above Foundation to Plinth' => array('Basement / Plinth Slab Casting Intimation Date' => 'plinth_intimation_date'),
            'CC Issued & Commencement of Construction' => array('CC Letter No.' => 'substructure_application_number', 'CC Issue Date' => 'substructure_cc_date', 'Intimation of Commencement Date' => 'commencement_intimation_date', 'Construction Start Date' => 'construction_start_date'),
        ),
        'documents' => array('CC Letter with PCC-approved drawings', 'Intimation of Commencement of Construction'),
        'section_documents' => array('CC Issued & Commencement of Construction' => array('CC Letter with PCC-approved drawings', 'Intimation of Commencement of Construction')),
        'checklists' => array(
            'CC Application - Sub-structure' => array('Application for Commencement Certificate (Sub-structure)' => 'Form CC-A-01', 'Indemnity Bond' => 'Annexure 9 - original', 'Construction Manual & Methodology' => 'Annexure 11', 'Certificate of Design Team' => 'Form CC-A-02 / CC-A-03', 'Green Building, EHS & compliance report' => 'Application No.'),
            '3.1 Foundation Only' => array('DBR (Design Basis Report) - Structural & Soil Report' => 'Design Consultant / PCC review', 'Framing Plan' => 'Structural DC', 'Software Models' => 'ETABS / SAFE', 'GFC Drawings - Foundation' => 'Annexure 18'),
            '3.2 Above Foundation to Plinth' => array('Software Models' => 'ETABS / SAFE', 'GFC Drawings - Foundation to Plinth' => 'Annexure 18'),
        ),
    ),
    'plinth-completion' => array(
        'title' => 'Plinth Completion', 'status' => 'Locked',
        'sections' => array(
            '4(a) Application for Certificate' => array('Application Date' => 'plinth_application_date'),
            '4(b) Site Visit' => array('Site Visit Date' => 'plinth_inspection_date', 'Inspection Team' => 'plinth_inspection_team', 'Construction as per Approved Plans' => 'construction_as_per_plans', 'As per UDAS & Co-ordinates' => 'as_per_udas', 'Observations' => 'plinth_observations', 'Compliance Due Date' => 'plinth_compliance_due', 'Compliance Submitted On' => 'plinth_compliance_submitted'),
            '4(c) Verified Drawing of Plinth Co-ordinates & Level' => array('Plinth Co-ordinates - Easting' => 'plinth_easting', 'Plinth Co-ordinates - Northing' => 'plinth_northing', 'Plinth Level (m)' => 'plinth_level', 'Verified By' => 'plinth_verified_by', 'Plinth Completion Certificate No.' => 'plinth_approval_reference', 'Plinth Completion Certificate Date' => 'plinth_completion_date'),
        ),
        'documents' => array('Plinth Completion Application', 'Progress Certificate - Plinth Stage (Architect)', 'Progress Certificate - Plinth Stage (Structural Engineer)', 'Progress Certificate - Plinth Stage (PMC)', 'Compliance Report', 'Verified Drawing of Plinth Co-ordinates & Level', 'Plinth Completion Certificate'),
        'section_documents' => array(
            '4(a) Application for Certificate' => array('Plinth Completion Application', 'Progress Certificate - Plinth Stage (Architect)', 'Progress Certificate - Plinth Stage (Structural Engineer)', 'Progress Certificate - Plinth Stage (PMC)'),
            '4(b) Site Visit' => array('Compliance Report'),
            '4(c) Verified Drawing of Plinth Co-ordinates & Level' => array('Verified Drawing of Plinth Co-ordinates & Level', 'Plinth Completion Certificate'),
        ),
    ),
    'cc-superstructure' => array(
        'title' => 'CC - Superstructure', 'status' => 'Locked',
        'sections' => array('5. Superstructure Deliverables' => array('Slab Casting / Facade Installation Intimation Date' => 'superstructure_intimation_date'), 'Construction Progress & Site Visits' => array('Last GIFTCL / PCC Site Visit Date' => 'superstructure_inspection_date')),
        'documents' => array('Progress Certificate - First Storey', 'Progress Certificate - Middle Storey', 'Progress Certificate - Last Storey', 'Half-yearly Third-party EHS Audit Report'),
        'section_documents' => array('Construction Progress & Site Visits' => array('Progress Certificate - First Storey', 'Progress Certificate - Middle Storey', 'Progress Certificate - Last Storey', 'Half-yearly Third-party EHS Audit Report')),
        'checklists' => array('5. Superstructure Deliverables' => array('Application for Commencement Certificate (Super-structure)' => 'Form CC-A-01', 'Framing Plan' => 'Structural DC', 'Software Models' => 'ETABS', 'GFC Drawings - Superstructure' => 'Annexure 18', 'Facade Structural Design' => 'PCC proof check')),
    ),
    'cc-mepf' => array(
        'title' => 'CC - MEPF', 'status' => 'Locked',
        'sections' => array('6. MEPF Deliverables' => array('MEPF Installation Intimation Date' => 'mepf_intimation_date')),
        'documents' => array('DBR - MEPF Design & Basic Schematic Drawings', 'GAD (General Arrangement Drawing)', 'GFC (Good for Construction)', 'BIM (Building Information Modelling)'),
        'checklists' => array('6. MEPF Deliverables' => array('DBR - MEPF Design & Basic Schematic Drawings' => 'Design Consultant / PCC review', 'GAD (General Arrangement Drawing)' => 'Approved by GIFTCL', 'GFC (Good for Construction)' => 'Annexure 18', 'BIM (Building Information Modelling)' => 'Model file')),
    ),
    'cc-mepf-stage-ii' => array(
        'title' => 'CC - MEPF (Stage II)', 'status' => 'Locked',
        'sections' => array('7. MEPF (Stage II) Deliverables' => array()),
        'documents' => array('Software Model', 'GFC Drawing'),
        'checklists' => array('7. MEPF (Stage II) Deliverables' => array('Software Model' => 'MEPF Design Consultant', 'GFC Drawing' => 'Annexure 18')),
    ),
    'occupancy-certificate' => array(
        'title' => 'Occupancy Certificate', 'status' => 'Locked',
        'sections' => array(
            '8(a) OC Application' => array('OC Application Date' => 'oc_application_date', 'Approved BUA (sq m)' => 'approved_bua', 'As-built BUA (sq m)' => 'as_built_bua', 'Additional BUA Allotted (sq m)' => 'additional_bua'),
            '8(b) Final Inspection' => array('Site Visit Date (PCC + GIFTCL)' => 'oc_inspection_date', 'Site Visit Compliance Report Shared On' => 'oc_visit_report_date', 'Compliances Submitted On' => 'oc_compliance_submitted', 'NOC Issued by PCC & GIFTCL On' => 'oc_noc_date'),
            '8(c) Occupancy Certificate Issued' => array('Competent Authority' => 'oc_authority', 'Development Committee Meeting Date' => 'oc_committee_date', 'OC No.' => 'oc_reference', 'OC Issue Date' => 'oc_issue_date', 'Lease Deed Execution Date' => 'lease_deed_execution_date', 'Lease Deed Registration No.' => 'lease_deed_registration_number'),
        ),
        'documents' => array('Site Visit Compliance Report', 'NOC from PCC & GIFTCL Team', 'Occupancy Certificate', 'Registered Lease Deed (GIFTCL / GIFT SEZ)'),
        'section_documents' => array('8(b) Final Inspection' => array('Site Visit Compliance Report', 'NOC from PCC & GIFTCL Team'), '8(c) Occupancy Certificate Issued' => array('Occupancy Certificate', 'Registered Lease Deed (GIFTCL / GIFT SEZ)')),
        'checklists' => array('8(a) OC Application' => array('Application for Occupancy Certificate' => 'Form OC-A-01', 'As-built Architectural Drawings (ODAS + hard copy)' => 'Annexure 19', 'As-built Structural & MEPF Drawings' => 'Annexure 20', 'Scrutiny Fee & Labour Cess receipts' => 'Demand note', 'Tree Plantation - list with number, species & photographs' => 'Tree plantation record', 'NOC - Lift Licence' => 'Department NOC', 'NOC - Fire Safety Certificate' => 'Department NOC', 'NOC - Chief Electrical Inspector Certificate' => 'Department NOC', 'Completion Certificate - Architect' => 'Annexure 12', 'Structural Stability Certificate - Structural Engineer' => 'Annexure 13', 'Completion Certificate - MEPF Engineer' => 'Annexure 14', 'Completion Certificate - PMC' => 'Annexure 15', 'Beacon Lights & Lightning Arrestor certificates' => 'With photographs', 'Green Building compliance & final IGBC submission' => 'Registration certificate', 'BIM Model' => 'Revit - soft copy', 'Insurance Policy' => 'Policy document', 'Declaration cum Undertaking' => 'Annexure 16 - original', 'Concrete & Steel Test Reports' => 'Mandatory disclosure', 'C&M Provisions Report & AMC (Lift, Fire)' => 'Agency name & contract', 'EHS, RWH, DMP, EC & ECBC Compliance Reports' => 'Developer + Consultant', 'Revised LOA / Agreement to Lease (if BUA or land changed)' => 'Copy')),
    ),
);

$dlpStageTitles = array();
foreach ($dlpStages as $dlpStageInfo) $dlpStageTitles[] = $dlpStageInfo['title'];
$dlpStageNumber = 0;
foreach ($dlpStages as $dlpStageKey => $dlpStage) {
    $dlpStageNumber++;
    $dlpStageValues = isset($stage_values[$dlpStageKey]) && is_array($stage_values[$dlpStageKey]) ? $stage_values[$dlpStageKey] : array();
    $dlpStageDocuments = isset($stage_documents[$dlpStageKey]) && is_array($stage_documents[$dlpStageKey]) ? $stage_documents[$dlpStageKey] : array();
    $dlpStageRows = isset($stage_rows[$dlpStageKey]) && is_array($stage_rows[$dlpStageKey]) ? $stage_rows[$dlpStageKey] : array();
    $this->load->view('developer_lead_project/partials/stage_panel', array(
        'dlpStageKey' => $dlpStageKey,
        'dlpStage' => $dlpStage,
        'dlpStageNumber' => $dlpStageNumber,
        'dlpStageValues' => $dlpStageValues,
        'dlpStageDocuments' => $dlpStageDocuments,
        'dlpStageRows' => $dlpStageRows,
        'dlpStageTitles' => $dlpStageTitles,
    ));
}