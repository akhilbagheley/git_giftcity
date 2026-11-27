<article class="dlp-panel" id="dlpPanel-project-location" data-dlp-panel="project-location" hidden aria-labelledby="dlpLocationHeading">
    <form class="dlp-panel-card dlp-static-form" id="dlpLocationForm" method="post" action="<?= site_url('DeveloperLeadProject/saveProjectLocation'); ?>" novalidate>
        <?= dlp_form_context($projectToken); ?>
        <header class="dlp-panel-heading">
            <h2 id="dlpLocationHeading">Project Location</h2>
            <span class="dlp-panel-note">Co-ordinates as per UDAS – Arch</span>
        </header>

        <section class="dlp-form-card" aria-labelledby="dlpLocationDetailsHeading">
            <h3 class="dlp-card-heading" id="dlpLocationDetailsHeading">Location Details</h3>
            <div class="dlp-form-grid">
                <div class="dlp-form-group">
                    <label for="locBoundaryArea">Block Boundary Area (sq m)</label>
                    <input class="form-control" id="locBoundaryArea" name="block_boundary_area" type="number" value="<?= dlp_value($projectLocation, 'block_boundary_area'); ?>" min="0" step="0.01" placeholder="[Area]">
                </div>
                <div class="dlp-form-group">
                    <label for="locEasting">Easting (UDAS) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="locEasting" name="easting" type="text" value="<?= dlp_value($projectLocation, 'easting'); ?>" placeholder="[Easting]" required>
                </div>
                <div class="dlp-form-group">
                    <label for="locNorthing">Northing (UDAS) <span class="dlp-required">*</span></label>
                    <input class="form-control" id="locNorthing" name="northing" type="text" value="<?= dlp_value($projectLocation, 'northing'); ?>" placeholder="[Northing]" required>
                </div>
            </div>
            <div class="dlp-map-preview" role="img" aria-label="Map preview placeholder">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>Map preview — building footprint and block boundary from UDAS co-ordinates</span>
            </div>
        </section>

        <div class="dlp-form-actions">
            <span class="dlp-save-notice" role="status" hidden></span>
            <button type="reset" class="btn dlp-btn-outline">Cancel</button>
            <button type="submit" class="btn dlp-btn-primary">Save Location</button>
        </div>
    </form>
</article>
