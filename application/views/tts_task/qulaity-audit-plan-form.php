<form id="inspectionPlanForm">
    <div class="row g-3">

    <input type="hidden" name="audit_plan_id" id="audit_plan_id" value="" >

        <!-- Quality Audit Category -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Quality Audit Category <span class="text-danger">*</span></label>
            <select class="form-control" name="quality_audit_category_id" id="quality_audit_category_id" required>
                <option value="">Select Quality Audit Category</option>
                <?php if(isset($QualityAuditCat) && !empty($QualityAuditCat)){
                    foreach($QualityAuditCat as $QACategoryList){?>
                <option value="<?= $QACategoryList->id ?>"><?= $QACategoryList->name; ?></option>
                <?php } }?>
            </select>
        </div>

        <!-- Project Name -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Project Name <span class="text-danger">*</span></label>
            <select class="form-control" name="project_id" id="project_id" required>
                <option value="" selected disabled>Select Project</option>
            </select>
        </div>

        <!-- Lead Department -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Lead Department <span class="text-danger">*</span></label>
            <input type="text" id="lead_department_id" name="lead_department_id" class="form-control" readonly placeholder="Auto-filled">
        </div>

        <!-- Executing Department / Agency -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Executing Department <span class="text-danger">*</span></label>
            <input type="text" id="executing_department_id" name="executing_department_id" class="form-control" readonly placeholder="Auto-filled">
        </div>

        <!-- Cost -->
        <div class="col-md-4 mb-3">
            <label class="form-label">Cost In Cr. <span class="text-danger">*</span></label>
            <input type="text" id="cost" name="cost" class="form-control" placeholder="Enter Cost">
        </div>

        <!-- Audit Stage -->
        <div class="col-md-4 mb-3">
            <label class="form-label">Audit Stage <span class="text-danger">*</span></label>
            <select id="audit_stage" name="audit_stage" class="form-control" required>
                <option value="" selected disabled>Select Audit Stage</option>
            </select>
        </div>

        <!-- Progress -->
        <div class="col-md-4 mb-3">
            <label class="form-label">Actual Progress w.r.t. PIMS <span class="text-danger">*</span></label>
            <input type="text" id="progress" name="progress" class="form-control" placeholder="Enter Progress">
        </div>

        <!-- Audit Dates -->
        <div class="col-md-4 mb-3">
            <label class="form-label">Schedule Start Date <span class="text-danger">*</span></label>
            <input type="date" id="start_date" name="start_date" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Schedule End Date <span class="text-danger">*</span></label>
            <input type="date" id="end_date" name="end_date" class="form-control">
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Select Users <span class="text-danger">*</span></label>
            <!-- Note: name="user_id[]" with multiple attribute -->
            <select class="form-control select2" name="user_id[]" id="user_id" multiple="multiple" required>
                <?php if(isset($QualityAuditUser) && !empty($QualityAuditUser)){
                    foreach($QualityAuditUser as $QACategoryUserList){?>
                <option value="<?= $QACategoryUserList->user_id ?>"><?= $QACategoryUserList->user_full_name; ?></option>
                <?php } }?>
            </select>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="text-right pt-3 border-top">
        <button type="button" class="btn btn-light border" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk mr-2"></i>Save Quality Audit Plan
        </button>
    </div>
</form>