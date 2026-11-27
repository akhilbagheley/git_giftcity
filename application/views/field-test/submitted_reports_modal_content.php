<?php if(!empty($reports)) { ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>KML File</th>
                <th>Report PDF</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php $s_no = 1; foreach($reports as $report){ ?>
            <tr>
                <td><?= $s_no++; ?></td>
                <td><?= !empty($report->start_date) ? date('d-m-Y', strtotime($report->start_date)) : '' ?></td>
                <td><?= !empty($report->end_date) ? date('d-m-Y', strtotime($report->end_date)) : '' ?></td>
                <td>
                    <?php if(!empty($report->location_kml)){ ?>
                        <a href="<?= base_url('uploads/location_document/'.$report->location_kml) ?>" target="_blank">View KML</a>
                    <?php } ?>
                </td>
                <td>
                    <?php if(!empty($report->testing_report)){ ?>
                        <a href="<?= base_url('uploads/location_document/'.$report->testing_report) ?>" target="_blank">View PDF</a>
                    <?php } ?>
                </td>
                <td><?= $report->remarks ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } else { ?>
    <p class="text-center">No submitted reports found.</p>
<?php } ?>
