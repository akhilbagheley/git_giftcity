<?php if (!empty($instructions)) {
    foreach ($instructions as $inst) {
        $statusClass = 'badge-warning text-dark';
        $statusText = 'Pending';
        $badgeBg = '#ffc107';
        if ($inst->instruction_status == 1) {
            $statusClass = 'badge-danger text-white';
            $statusText = 'Delayed';
            $badgeBg = '#dc3545';
        } else if ($inst->instruction_status == 2) {
            $statusClass = 'badge-success text-white';
            $statusText = 'Completed';
            $badgeBg = '#28a745';
        }
        
        $creator = $inst->created_by_input ? $inst->created_by_input : ($inst->user_full_name ? $inst->user_full_name : '');
        $designation = !empty($inst->user_designation) ? ' (' . $inst->user_designation . ')' : '';
        $dateStr = $inst->instruction_date ? date('d-m-Y', strtotime($inst->instruction_date)) : 'N/A';
?>
        <div class="instruction-scroll-card instruction-card-item" 
             data-id="<?= $inst->id ?>" 
             data-text="<?= htmlspecialchars($inst->instruction) ?>" 
             style="flex: 0 0 280px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; cursor: pointer; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge <?= $statusClass ?>" style="font-size: 9px; padding: 3px 6px; font-weight: bold; background-color: <?= $badgeBg ?>; color: #fff;"><?= $statusText ?></span>
                    <span style="font-size: 10px; color: #94a3b8; font-weight: 600;">ID: #<?= $inst->id ?></span>
                </div>
                <div style="font-size: 13px; font-weight: 600; color: #1e293b; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 8px;" title="<?= htmlspecialchars($inst->instruction) ?>">
                    <?= htmlspecialchars($inst->instruction) ?>
                </div>

                <!-- LATEST COMMENT BOX (Agar comment hoga tabhi dikhega) -->
                <?php if (!empty($inst->latest_comment)): ?>
                    <div style="background: #f8fafc; border-left: 3px solid #cbd5e1; padding: 6px 8px; border-radius: 4px; margin-top: 8px; margin-bottom: 10px;">
                        <div style="font-size: 11px; font-weight: 600; color: #475569; display: flex; justify-content: space-between; align-items: center;">
                            <span class="text-truncate" style="max-width: 140px;"><i class="fa fa-reply" style="transform: scaleX(-1); font-size: 10px; color: #94a3b8;"></i> <?= htmlspecialchars($inst->comment_by) ?></span>
                            <span style="font-size: 9px; color: #94a3b8; font-weight: normal;"><?= date('d-m-Y H:i', strtotime($inst->comment_time)) ?></span>
                        </div>
                        <div style="font-size: 11px; color: #64748b; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-top: 3px;" title="<?= htmlspecialchars($inst->latest_comment) ?>">
                            <?= htmlspecialchars($inst->latest_comment) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <div style="font-size: 11px; color: #64748b; margin-bottom: 4px; display: flex; align-items: center; gap: 4px;">
                    <i class="fa fa-user" style="color: #94a3b8;"></i> 
                    <span class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($creator . (!empty($designation) ? ' (' . $inst->user_designation . ')' : '')) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center" style="font-size: 11px; color: #94a3b8; margin-top: 6px; border-top: 1px solid #f1f5f9; padding-top: 6px;">
                    <span><i class="fa fa-calendar" style="margin-right: 3px; color: #cbd5e1;"></i> <?= $dateStr ?></span>
                    <span style="font-weight: 600; color: #043cb5; background: #eff6ff; padding: 2px 6px; border-radius: 4px;">
                        <i class="fa fa-comments" style="margin-right: 3px;"></i> <?= $inst->discussion_count ?>
                    </span>
                </div>
            </div>
        </div>
<?php } } else { ?>
    <div class="text-muted text-center py-3" style="width: 100%; font-size: 13px;">No instructions found for this project.</div>
<?php } ?>