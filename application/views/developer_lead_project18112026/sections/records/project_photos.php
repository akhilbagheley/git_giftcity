<article class="dlp-panel" id="dlpPanel-project-photos" data-dlp-panel="project-photos" hidden aria-labelledby="dlpPhotosHeading">
    <div class="dlp-panel-card">
        <header class="dlp-panel-heading">
            <h2 id="dlpPhotosHeading">Project Photos</h2>
            <span class="dlp-panel-note">Photos are tagged to a stage and category</span>
        </header>

        <form class="dlp-static-form" id="dlpPhotosForm" method="post" action="" enctype="multipart/form-data" novalidate>
            <section class="dlp-form-card" aria-labelledby="dlpUploadPhotosHeading">
                <h3 class="dlp-card-heading" id="dlpUploadPhotosHeading">Upload Photos</h3>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="phStage">Stage <span class="dlp-required">*</span></label>
                        <select class="form-control" id="phStage" name="photo_stage" required>
                            <option value="">General / Stage 1–8</option>
                            <option value="general">General</option>
                            <option value="stage_1">Stage 1 · Allotment</option>
                            <option value="stage_2">Stage 2 · DP Process</option>
                            <option value="stage_3">Stage 3 · CC – Substructure</option>
                            <option value="stage_4">Stage 4 · Plinth Completion</option>
                            <option value="stage_5">Stage 5 · CC – Superstructure</option>
                            <option value="stage_6">Stage 6 · CC – MEPF</option>
                            <option value="stage_7">Stage 7 · CC – MEPF (Stage II)</option>
                            <option value="stage_8">Stage 8 · Occupancy Certificate</option>
                        </select>
                    </div>
                    <div class="dlp-form-group">
                        <label for="phCategory">Photo Category <span class="dlp-required">*</span></label>
                        <select class="form-control" id="phCategory" name="photo_category" required>
                            <option value="">Construction progress / Site visit / Tree plantation / Beacon lights / Lightning arrestor</option>
                            <option value="construction_progress">Construction progress</option>
                            <option value="site_visit">Site visit</option>
                            <option value="tree_plantation">Tree plantation</option>
                            <option value="beacon_lights">Beacon lights</option>
                            <option value="lightning_arrestor">Lightning arrestor</option>
                        </select>
                    </div>
                    <div class="dlp-form-group">
                        <label for="phDate">Photo Date <span class="dlp-required">*</span></label>
                        <input class="form-control" id="phDate" name="photo_date" type="date" required>
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="phCaption">Caption</label>
                        <input class="form-control" id="phCaption" name="photo_caption" type="text" placeholder="[Caption]">
                    </div>
                    <div class="dlp-form-group dlp-full">
                        <label for="phFiles">Photos <span class="dlp-required">*</span></label>
                        <div class="dlp-upload-box">
                            <input class="dlp-file-input" id="phFiles" name="project_photos[]" type="file" accept=".jpg,.jpeg,.png" multiple required>
                            <span class="dlp-file-picker" aria-hidden="true"><i class="fa fa-upload"></i> Choose file</span>
                            <span class="dlp-file-name" aria-live="polite">JPG / PNG · multiple allowed</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="dlp-form-actions">
                <span class="dlp-save-notice" role="status" hidden></span>
                <button type="submit" class="btn dlp-btn-primary">Upload Photos</button>
            </div>
        </form>

        <section class="dlp-form-card" aria-labelledby="dlpGalleryHeading">
            <h3 class="dlp-card-heading" id="dlpGalleryHeading">Gallery</h3>
            <div class="dlp-gallery">
                <figure class="dlp-gallery-item">
                    <div class="dlp-gallery-thumb" aria-hidden="true">Photo</div>
                    <figcaption><strong>[Caption] · Stage 3</strong><span>Construction progress · [DD-MM-YYYY]</span></figcaption>
                </figure>
                <figure class="dlp-gallery-item">
                    <div class="dlp-gallery-thumb" aria-hidden="true">Photo</div>
                    <figcaption><strong>[Caption] · Stage 3</strong><span>Site visit · [DD-MM-YYYY]</span></figcaption>
                </figure>
                <figure class="dlp-gallery-item">
                    <div class="dlp-gallery-thumb" aria-hidden="true">Photo</div>
                    <figcaption><strong>[Caption] · Stage 2</strong><span>Construction progress · [DD-MM-YYYY]</span></figcaption>
                </figure>
                <figure class="dlp-gallery-item">
                    <div class="dlp-gallery-thumb" aria-hidden="true">Photo</div>
                    <figcaption><strong>[Caption] · Stage 3</strong><span>Construction progress · [DD-MM-YYYY]</span></figcaption>
                </figure>
                <figure class="dlp-gallery-item">
                    <div class="dlp-gallery-thumb" aria-hidden="true">Photo</div>
                    <figcaption><strong>[Caption] · Stage 4</strong><span>Site visit · [DD-MM-YYYY]</span></figcaption>
                </figure>
                <figure class="dlp-gallery-item">
                    <div class="dlp-gallery-thumb" aria-hidden="true">Photo</div>
                    <figcaption><strong>[Caption] · Stage 8</strong><span>Tree plantation · [DD-MM-YYYY]</span></figcaption>
                </figure>
            </div>
        </section>
    </div>
</article>
