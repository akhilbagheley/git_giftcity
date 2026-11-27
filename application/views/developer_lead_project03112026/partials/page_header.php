<header class="dlp-page-header">
    <div class="dlp-header-copy">
        <h1 class="dlp-page-title">Update Project · Developer Led</h1>
        <p class="dlp-breadcrumb"><?= html_escape(isset($project_name) ? $project_name : (isset($project->project_title) ? $project->project_title : 'Developer Project Name')); ?> / <?= html_escape(isset($plot_name) ? $plot_name : 'Plot XXX'); ?> / GIFT City</p>
    </div>
    <div class="dlp-header-actions">
        <button type="button" class="btn dlp-btn-outline" id="dlpGoBack">Go Back</button>
        <?php if (!empty($summary_url)) { ?>
            <a class="btn dlp-btn-outline" href="<?= html_escape($summary_url); ?>">View Summary</a>
        <?php } else { ?>
            <button type="button" class="btn dlp-btn-outline" disabled title="Project summary is not available">View Summary</button>
        <?php } ?>
        <button type="button" class="btn dlp-btn-primary" id="dlpFullscreen" aria-label="Enter full screen">Full Screen</button>
    </div>
</header>