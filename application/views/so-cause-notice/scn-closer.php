<form id="SCNCloserForm" method="post" enctype="multipart/form-data">
          <input type="hidden" name="scn_id" id="scn_response_id" value="<?= $scnInfo->id; ?>">
            <!-- Row 1: Project -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Project:</div>
              <div class="col-md-10" id="m_project"><?= htmlspecialchars($scnInfo->project_title); ?></div>
            </div>

            <!-- Row 2: Officer + Allotment + Release -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Officer:</div>
              <div class="col-md-3" id="m_officer"><?= htmlspecialchars($scnInfo->scn_created_officer_name); ?></div>

              <div class="col-md-2 font-weight-bold">Allotment Date:</div>
              <div class="col-md-2" id="m_dates"><?= htmlspecialchars($scnInfo->allotment_start_date); ?></div>

              <div class="col-md-2 font-weight-bold">SCN Release Date:</div>
              <div class="col-md-2" id="m_release">><?= htmlspecialchars($scnInfo->scn_release_date); ?></div>
            </div>


            <!-- Row 3: Subject -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Subject:</div>
              <div class="col-md-10" id="m_subject"><?= htmlspecialchars($scnInfo->subject); ?></div>
            </div>

            <!-- Row 4: Remark -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">SCN Remark:</div>
              <div class="col-md-10" id="m_remark"><?= htmlspecialchars($scnInfo->scn_remark); ?></div>
            </div>


              <!-- Row 3: Subject -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Response Date:</div>
              <div class="col-md-10" id="m_subject"><?= htmlspecialchars($scnInfo->scn_response_date); ?></div>
            </div>

            <!-- Row 4: Remark -->
            <div class="row mb-2">
              <div class="col-md-1 font-weight-bold">Resonse Remark:</div>
              <div class="col-md-10" id="m_remark"><?= htmlspecialchars($scnInfo->scn_response_remark); ?></div>
            </div>


            <hr>

            <h5>SCN Closer</h5>

            <div class="row">
              <div class="form-group col-md-6">
                <label class="required">Closed Date</label>
                <input type="date" name="closed_date" placeholder="Closed Date" id="closed_date" class="form-control" value="<?= $scnInfo->closed_date; ?>">
              </div>
              <div class="form-group col-md-6">
                <label class="required">Closed by</label>
                <input type="text" name="closed_by" placeholder="Type Designation" id="closed_by" class="form-control"  value="<?= $scnInfo->closed_by; ?>">
              </div>

              <div class="form-group col-md-6">
                <label class="required">Upload Signed Document</label>
                <input type="file" name="upload_signed_document" id="upload_signed_document" class="form-control">

                <div id="existing_response_file" class="mt-2">
                  <?php if (!empty($scnInfo->upload_signed_document)) : ?>
                        <a href="<?= base_url('uploads/inspection_document/' . $scnInfo->upload_signed_document); ?>"
                          target="_blank"
                          class="text-primary text-decoration-none">

                            <i class="fas fa-image me-1"></i>
                            View Uploaded Image
                        </a>
                    <?php endif; ?>
                </div> <!-- placeholder for file link -->
              </div>
            </div>



            <div class="form-group">
              <label class="required">SCN Close Remark</label>
              <textarea name="scn_close_remark" id="scn_close_remark" class="form-control"><?=$scnInfo->scn_close_remark; ?></textarea>
            </div>
            <div class="btn-toolbar justify-content-end">
              <button type="button" id="CloaseResponse" class="btn btn-success">Save Closer</button>
            </div>
              </form>