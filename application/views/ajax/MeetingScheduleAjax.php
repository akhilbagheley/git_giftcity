<hr style="background: #a73136; margin-bottom: 6px; opacity: 0.3; margin-top: 6px;">
<p style="margin-bottom: 0px; font-size: 12px; color: black; font-weight: 600;text-align: center;"><?= date('d', strtotime($meeting_date)); ?> <?= date('M', strtotime($meeting_date)); ?> | <?= date('D', strtotime($meeting_date)); ?></p>
<hr style="background: #a73136; margin-bottom: 2px; opacity: 0.3; margin-top: 6px;">




<?php
if (isset($meetingSchedules) && !empty($meetingSchedules)) {

    foreach ($meetingSchedules as $key => $meetingSchedule) { ?>
 <div class="meetinghi">
        <div class="card card_body mt-2 meetingrow">
            <div class="row">
                <div class="col-md-2">
                    <div class="bordersection"></div>
                </div>
                <div class="col-md-9 meetTeam">
                    <h4 class="Team_Meeting"><a title="<?=$meetingSchedule->meeting_name; ?>" href="<?= base_url() ?>dashboard/createmeetingschedule/<?php
                                                                                                        $date_now = time();
                                                                                                        $datetime = $meetingSchedule->meeting_date . ' ' . $meetingSchedule->meeting_end_time;
                                                                                                        $date_convert = strtotime($datetime);
                                                                                                        if ($date_now > $date_convert) {
                                                                                                            echo 'request';
                                                                                                        } else {
                                                                                                            echo 'upcoming';
                                                                                                        }
                                                                                                        ?>/<?=$meetingSchedule->meeting_schedule_id?>"><?php echo substr($meetingSchedule->meeting_name, 0, 20); ?><?php if (strlen($meetingSchedule->meeting_name) > 20) {
                                                                    echo "...";
                                                                } ?></a>
                        <span><?= date('h:i A', strtotime($meetingSchedule->meeting_start_time)) . '-' . date('h:i A', strtotime($meetingSchedule->meeting_end_time)) ?></span>
                       <!--  <p><?= $meetingSchedule->meeting_location ?></p> -->
                    </h4>
                </div>
            </div>
        </div>
</div>
    <?php }
}

if (isset($meetingRequests) && !empty($meetingRequests)) {

    foreach ($meetingRequests as $key => $meetingRequest) { ?>
        <div class="meetinghi">
        <div class="card card_body mt-2 meetingrow">
            <div class="row">
                <div class="col-md-2">
                    <div class="bordersection"></div>
                </div>
                <div class="col-md-9 meetTeam">
                    <a title="<?=$meetingSchedule->meeting_name; ?> href="<?= base_url(); ?>dashboard/createmeetingschedule/<?php
                                                                                $date_now = time();
                                                                                $datetime = $meetingRequest->meeting_date . ' ' . $meetingRequest->meeting_end_time;
                                                                                $date_convert = strtotime($datetime);
                                                                                if ($date_now > $date_convert) {
                                                                                    echo 'request';
                                                                                } else {
                                                                                    echo 'upcoming';
                                                                                }
                                                                                ?>/<?=$meetingRequest->meeting_schedule_id?>">
                        <h4 class="Team_Meeting"><?php echo substr($meetingRequest->meeting_name, 0, 20); ?><?php if (strlen($meetingRequest->meeting_name) > 20) {
                                                                                                                echo "...";
                                                                                                            } ?>
                            <span><?= date('h:i A', strtotime($meetingRequest->meeting_start_time)) . '-' . date('h:i A', strtotime($meetingRequest->meeting_end_time)) ?></span>
                            <p><?= $meetingRequest->meeting_location ?></p>
                        </h4>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php }
} ?>

<?php if (empty($meetingSchedules) && empty($meetingRequests)) { ?>
    <div class="card card_body mt-2 nomeetingavail">
        <div class="row">
            <div class="col-md-2">
                <div class="bordersection"></div>
            </div>
            <div class="col-md-9 meetTeam ">
                No meeting available
            </div>
        </div>
    </div>
<?php } ?>