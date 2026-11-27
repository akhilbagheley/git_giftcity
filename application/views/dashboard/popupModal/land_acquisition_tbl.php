<div class="grid-view-tbl table-responsive mobile-table-view">
<table class="table table-hover table-bordered PopupTableLandAcquisition" id="PopupTableLandAcquisitionTbl">
    <thead >
        <?php
        // Define table headers based on $whichpopup

        $headers = [
            'land_acquisition_required_yes' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Required'],
            'land_acquisition_required_no' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Required'],
            'land_acquisition_status_started' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Status'],
            'land_acquisition_status_to_be_started' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Status'],
            'land_acquisition_status_pending_for_approval' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Status'],
            'land_acquisition_type_public' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Type'],
            'land_acquisition_type_private' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Type'],
            'land_acquisition_type_both' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Type'],
            'land_acquisition_area_area' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Type', 'Land Acquisition Area (in Acres)'],
            'land_acquisition_area_amt' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Type', 'Land Acquisition Amount(in Cr.)'],
            'land_acquisition_area_compensation_amt' => ['S.No.', 'Project Name', 'Department Name', 'Land Acquisition Type', 'Compensation Amount(in Cr.)'],
        ];


        // Render the table header dynamically
        if (isset($headers[$whichpopup])) {
            echo "<tr>";
            foreach ($headers[$whichpopup] as $header) {
                echo "<th>{$header}</th>";
            }
            echo "</tr>";
        }
        ?>
    </thead>
    <tbody>
        <?php
        // Status Mapping
        $statusMapping = [
            1 => 'Started',
            2 => 'To be Started',
            3 => 'Pending for Approval'
        ];

        // Type Mapping
        $typeMapping = [
            1 => 'Public',
            2 => 'Private',
            3 => 'Both Public and Private'
        ];

        // Check if data exists
        if (!empty($landAcquistionArr) && isset($headers[$whichpopup])) {
            $i = 1;
            foreach ($landAcquistionArr as $landData) {
                $displayValue = 'N/A';
                $bgClass = 'badge badge-soft-secondary p-1 px-2';
                // Determine the appropriate display value based on $whichpopup
                if (strpos($whichpopup, 'land_acquisition_required') !== false) {
                    $displayValue = $landData->land_acquisition_req ? 'Yes' : 'No';
                    $bgClass = $landData->land_acquisition_req ? 'badge badge-soft-success p-1 px-2' : 'badge badge-soft-danger p-1 px-2';
                } elseif (strpos($whichpopup, 'land_acquisition_status') !== false) {
                    $displayValue = $statusMapping[$landData->land_acquisition_status] ?? 'N/A';
                    switch ($landData->land_acquisition_status) {
                        case 1:
                            $bgClass = 'badge badge-soft-success p-1 px-2'; // Started (Green)
                            break;
                        case 2:
                            $bgClass = 'badge badge-soft-warning p-1 px-2'; // To be Started (Yellow)
                            break;
                        case 3:
                            $bgClass = 'badge badge-soft-danger p-1 px-2'; // Pending for Approval (Red)
                            break;
                        default:
                            $bgClass = 'badge badge-soft-secondary p-1 px-2'; // Unknown (Gray)
                    }
                } elseif (strpos($whichpopup, 'land_acquisition_type') !== false || strpos($whichpopup, 'land_acquisition_area') !== false) {
                    $displayValue = $typeMapping[$landData->land_type] ?? 'N/A';
                    switch ($landData->land_type) {
                        case 1:
                            $bgClass = 'badge badge-soft-success p-1 px-2'; // Public (Blue)
                            break;
                        case 2:
                            $bgClass = 'badge badge-soft-warning p-1 px-2'; // Private (Light Blue)
                            break;
                        case 3:
                            $bgClass = 'badge badge-soft-info p-1 px-2'; // Both Public & Private (Purple)
                            break;
                        default:
                            $bgClass = 'badge badge-soft-secondary p-1 px-2'; // Unknown (Gray)
                    }
                }

                // Output table row href=<?= base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($proAppData->project_id)
                echo "<tr>
                <td>{$i}</td>
                <td>
                    <a class='tbl-text-link' href='" . base_url('dashboard/getDetailsOnProjectIdBased/'.encrypt($landData->project_id))."' 
                       target='_blank' 
                       onclick='setProjectAndRunFunctions({$landData->project_id});'>
                        {$landData->project_title}
                    </a>
                </td>
                <td>{$landData->agency_name}</td>
                <td><span class='{$bgClass}'>{$displayValue}</span></td>";


                // Additional column for Land Acquisition Area if applicable
                //if (strpos($whichpopup, 'land_acquisition_area_area') !== true) {
                if ($whichpopup == 'land_acquisition_area_area') {
                    echo "<td>{$landData->land_area}</td>";
                }
                //if (strpos($whichpopup, 'land_acquisition_area_amt') !== true) {
                if ($whichpopup == 'land_acquisition_area_amt') {
                    // echo "<td>" . moneyFormatIndia($landData->land_acquisition_amount) . "</td>";

                    $landAcqAmount = $landData->land_acquisition_amount;

                    echo "<td>";
                    if (!empty($landAcqAmount) && $landAcqAmount != null && $landAcqAmount != '') {
                        $landAcqAmountInCrore = (Int)$landAcqAmount / 10000000; // Convert to crore (1 crore = 1 crore = 1,00,00,000)
                        echo (number_format($landAcqAmountInCrore, 2)) . " Cr";
                    } else {
                        echo "-";
                    }
                    echo "</td>";
                }
                //if (strpos($whichpopup, 'land_acquisition_area_compensation_amt') !== true) {
                if ($whichpopup == 'land_acquisition_area_compensation_amt') {
                    $landAmount = $landData->land_compensation_amount;

                    echo "<td>";
                    if (!empty($landAmount) && $landAmount != null && $landAmount != '') {
                        $landAmountInCrore = (Int)$landAmount / 10000000; // Convert to crore (1 crore = 1 crore = 1,00,00,000)
                        echo (number_format($landAmountInCrore, 2)) . " Cr";
                    } else {
                        echo "-";
                    }
                    echo "</td>";
                }

                echo "</tr>";
                $i++;
            }
        } else {
            // No data found
            $colspan = count($headers[$whichpopup] ?? [4]); // Dynamically set colspan based on table headers
            echo "<tr><td colspan='{$colspan}'>No data found</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>