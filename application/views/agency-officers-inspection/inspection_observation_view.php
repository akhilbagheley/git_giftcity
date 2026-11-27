<?php if (!empty($observations)): ?>
    <ul class="document-file-card observation-list-grid">
        <?php foreach ($observations as $row): ?>
            <li class="custom-card">
                <div class="field">
                    <span class="label-icon">
                        <i class="fas fa-tasks"></i>
                    </span>
                    <span class="value"><?= nl2br(htmlspecialchars($row->observation)) ?></span>
                </div> 
                <div class="field date-field">
                    <span class="label-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </span>
                    <span class="value modal-small-date"><small><?= date('d M Y, h:i A', strtotime($row->created_on)) ?></small></span>
                </div> 
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p class="text-muted text-center">No observation available.</p>
<?php endif; ?>