<div class="primary-dashboard-modal primary-project-list">
    <div class="primary__modal__dashboard__header">
        <div class="d-flex align-items-center">
            <span class="mr-2">Department</span>
            <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="viewToggle">
                <label class="custom-control-label" for="viewToggle"></label>
            </div>
            <span class="ml-2">Agency</span>
        </div>
        <div class="btn-toolbar">
            <button type="button" class="btn btn-primary" onclick="newDetail('ViewAllProjectData');">
                <i class="fa fa-eye"></i> View All
            </button>
        </div>
    </div>

    <ul class="primary__project__list__wrapper hover-item">
        <?php if (!empty($department)):
            $i = 1;
            foreach ($department as $data):
                $costCr = $data->cost / 10000000;
        ?>
            <li onclick="setActive(this); newDetail('<?= $data->agency_id ?>', '<?= isset($view_mode) ? $view_mode : 'department' ?>', '<?= $data->agency_id ?>');">
                <span class="counter__number"><?= $i++ ?></span>
                <div class="primary__wraper__content">
                    <p class="primary__agency__name primary__item">
                        <?= htmlspecialchars($data->agency_name) ?>
                    </p>
                    <p class="primary__project__count primary__item">
                        <span class="primary__item__icon">
                            <i class="fa-solid fa-diagram-project"></i>
                        </span>
                        <?= $data->project_count ?>
                        <small>Projects</small>
                    </p>
                    <p class="primary__project__cost primary__item">
                        <span class="primary__item__icon">
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                        </span>
                        <?= number_format($costCr, 2) ?>
                        <small>Crore</small>
                    </p>
                </div>
            </li>
        <?php endforeach;
        endif; ?>
    </ul>
</div>