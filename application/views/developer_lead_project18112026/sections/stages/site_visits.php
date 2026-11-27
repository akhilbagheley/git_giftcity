<article class="dlp-panel" id="dlpPanel-site-visits" data-dlp-panel="site-visits" hidden aria-labelledby="dlpSiteVisitsHeading">
    <div class="dlp-panel-card">
        <header class="dlp-panel-heading">
            <h2 id="dlpSiteVisitsHeading">Site Visits</h2>
            <span class="dlp-panel-note">Record GIFTCL / PCC site visits and the minutes of each visit</span>
        </header>

        <div class="dlp-tabs" role="tablist" aria-label="Site visit type" data-dlp-tabs>
            <button type="button" class="dlp-tab dlp-tab-active" id="dlpSvCivilTab" role="tab" aria-selected="true" aria-controls="dlpSvCivilPanel">Civil &amp; Facade</button>
            <button type="button" class="dlp-tab" id="dlpSvMepfTab" role="tab" aria-selected="false" aria-controls="dlpSvMepfPanel" tabindex="-1">MEPF</button>
        </div>

        <form class="dlp-static-form" id="dlpSvCivilPanel" role="tabpanel" aria-labelledby="dlpSvCivilTab" method="post" action="" enctype="multipart/form-data" novalidate>
            <section class="dlp-form-card" aria-labelledby="dlpSvCivilHeading">
                <h3 class="dlp-card-heading" id="dlpSvCivilHeading">Civil &amp; Facade</h3>
                <div class="dlp-form-grid">
                    <div class="dlp-form-group">
                        <label for="svComponent">Component <span class="dlp-required">*</span></label>
                        <select class="form-control" id="svComponent" name="civil_component" required>
                            <option value="">Sub-Structure / Super Structure / Facade</option>
                            <option value="sub_structure">Sub-Structure</option>
                            <option value="super_structure" selected>Super Structure</option>
                            <option value="facade">Facade</option>
                        </select>
                        <small>Choose the component the visits relate to</small>
                    </div>
                </div>
            </section>

            <section class="dlp-form-card" aria-labelledby="dlpSvCivilLogHeading">
                <h3 class="dlp-card-heading" id="dlpSvCivilLogHeading">Site Visit Log – Super Structure</h3>
                <div class="dlp-register-scroll">
                    <table class="dlp-register-table dlp-log-table">
                        <thead>
                            <tr><th scope="col">Site Visit No.</th><th scope="col">Date</th><th scope="col">Particulars</th><th scope="col">MOM Attachment</th></tr>
                        </thead>
                        <tbody id="dlpSvCivilRows">
                            <tr>
                                <td>SV-01</td>
                                <td>[DD-MM-YYYY]</td>
                                <td>[Particulars of the visit]</td>
                                <td><span class="dlp-file-link">[MOM_SV01.pdf]</span></td>
                            </tr>
                            <tr>
                                <td>SV-02</td>
                                <td>[DD-MM-YYYY]</td>
                                <td>[Particulars of the visit]</td>
                                <td><span class="dlp-file-link">[MOM_SV02.pdf]</span></td>
                            </tr>
                            <tr class="dlp-log-entry">
                                <td><input class="form-control" name="civil_visit_no[]" type="text" value="SV-03" aria-label="Site visit number"></td>
                                <td><input class="form-control" name="civil_visit_date[]" type="date" aria-label="Visit date"></td>
                                <td><input class="form-control" name="civil_visit_particulars[]" type="text" placeholder="[Observations / instructions]" aria-label="Particulars"></td>
                                <td><label class="dlp-table-btn dlp-table-btn-primary"><input class="dlp-native-upload" name="civil_visit_mom[]" type="file" accept=".pdf,.jpg,.jpeg,.png"><i class="fa fa-upload" aria-hidden="true"></i> Choose file</label><span class="dlp-table-file" data-dlp-file-name></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <template id="dlpSvCivilTemplate" data-dlp-target="dlpSvCivilRows">
                    <tr class="dlp-log-entry">
                        <td><input class="form-control" name="civil_visit_no[]" type="text" aria-label="Site visit number" data-dlp-visit-no></td>
                        <td><input class="form-control" name="civil_visit_date[]" type="date" aria-label="Visit date"></td>
                        <td><input class="form-control" name="civil_visit_particulars[]" type="text" placeholder="[Observations / instructions]" aria-label="Particulars"></td>
                        <td><label class="dlp-table-btn dlp-table-btn-primary"><input class="dlp-native-upload" name="civil_visit_mom[]" type="file" accept=".pdf,.jpg,.jpeg,.png"><i class="fa fa-upload" aria-hidden="true"></i> Choose file</label><span class="dlp-table-file" data-dlp-file-name></span></td>
                    </tr>
                </template>
                <div class="dlp-form-actions">
                    <span class="dlp-save-notice" role="status" hidden></span>
                    <button type="button" class="btn dlp-btn-outline" data-dlp-add-row="dlpSvCivilTemplate">+ Add Row</button>
                    <button type="submit" class="btn dlp-btn-primary">Save</button>
                </div>
            </section>
        </form>

        <form class="dlp-static-form" id="dlpSvMepfPanel" role="tabpanel" aria-labelledby="dlpSvMepfTab" method="post" action="" enctype="multipart/form-data" novalidate hidden>
            <section class="dlp-form-card" aria-labelledby="dlpSvMepfLogHeading">
                <h3 class="dlp-card-heading" id="dlpSvMepfLogHeading">Site Visit Log – MEPF</h3>
                <div class="dlp-register-scroll">
                    <table class="dlp-register-table dlp-log-table">
                        <thead>
                            <tr><th scope="col">Site Visit No.</th><th scope="col">Date</th><th scope="col">Particulars</th><th scope="col">MOM Attachment</th></tr>
                        </thead>
                        <tbody id="dlpSvMepfRows">
                            <tr>
                                <td>SV-01</td>
                                <td>[DD-MM-YYYY]</td>
                                <td>[Particulars of the visit]</td>
                                <td><span class="dlp-file-link">[MOM_MEPF_SV01.pdf]</span></td>
                            </tr>
                            <tr class="dlp-log-entry">
                                <td><input class="form-control" name="mepf_visit_no[]" type="text" value="SV-02" aria-label="Site visit number"></td>
                                <td><input class="form-control" name="mepf_visit_date[]" type="date" aria-label="Visit date"></td>
                                <td><input class="form-control" name="mepf_visit_particulars[]" type="text" placeholder="[Observations / instructions]" aria-label="Particulars"></td>
                                <td><label class="dlp-table-btn dlp-table-btn-primary"><input class="dlp-native-upload" name="mepf_visit_mom[]" type="file" accept=".pdf,.jpg,.jpeg,.png"><i class="fa fa-upload" aria-hidden="true"></i> Choose file</label><span class="dlp-table-file" data-dlp-file-name></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <template id="dlpSvMepfTemplate" data-dlp-target="dlpSvMepfRows">
                    <tr class="dlp-log-entry">
                        <td><input class="form-control" name="mepf_visit_no[]" type="text" aria-label="Site visit number" data-dlp-visit-no></td>
                        <td><input class="form-control" name="mepf_visit_date[]" type="date" aria-label="Visit date"></td>
                        <td><input class="form-control" name="mepf_visit_particulars[]" type="text" placeholder="[Observations / instructions]" aria-label="Particulars"></td>
                        <td><label class="dlp-table-btn dlp-table-btn-primary"><input class="dlp-native-upload" name="mepf_visit_mom[]" type="file" accept=".pdf,.jpg,.jpeg,.png"><i class="fa fa-upload" aria-hidden="true"></i> Choose file</label><span class="dlp-table-file" data-dlp-file-name></span></td>
                    </tr>
                </template>
                <div class="dlp-form-actions">
                    <span class="dlp-save-notice" role="status" hidden></span>
                    <button type="button" class="btn dlp-btn-outline" data-dlp-add-row="dlpSvMepfTemplate">+ Add Row</button>
                    <button type="submit" class="btn dlp-btn-primary">Save</button>
                </div>
            </section>
        </form>
    </div>
</article>
