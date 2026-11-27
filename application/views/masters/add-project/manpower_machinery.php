<?php $adminFlag = userPermission('tts_admin');
// echo "ss->".$adminFlag;die;
$readonly = '';
$readonlyVal = '';
$basicDisabled = '';
if (isset($adminFlag) && $adminFlag != 1) {
    $readonly = ""; //basicInformationReadOnly
    $readonlyVal = ''; //readonly
    $basicDisabled = '';
}
?>

 
<div class="card-body"> 
            <div class="card custom-card simhasth-c mb-3">
                <div class="card-header p-2">
                    <h2 class="card-title"><?= $this->lang->line('manpower_machinery_list') ?></h2>
                </div>
                <div class="card-body p-2">
                    <div class="list-add-table-view table-responsive table-grid-view mobile-table-view custom_scrollbar"> 
                        <table class=" table table-striped table-bordered table-sm task_table_list">
                            <thead class="header-dark">
                                <tr>
                                    <th class="sno"><?= $this->lang->line('s_no') ?></th>
                                    <th><?= $this->lang->line('date') ?></th>
                                    <th class="text-left"><?= $this->lang->line('no_of_manpower') ?></th>
                                    <th class="text-left"><?= $this->lang->line('no_of_machinery') ?></th>
									<th class="text-left"><?= $this->lang->line('manpower_machinery_remark') ?></th>
									<th class="text-left"><?= $this->lang->line('created_date') ?></th>
                                    <th><?= $this->lang->line('action') ?></th>
                                </tr>
                            </thead>
                            <tbody class="project_manpower_machinery_rows" id="project_manpower_machinery_rows">
                                <?php

                                if (isset($manpower_machinery) && !empty($manpower_machinery)) {
                                    $i = 0;
                                    foreach ($manpower_machinery as $ManpowerMachineryData) {
                                        $i++; ?>
                                        <tr  data-rowid="<?php echo $ManpowerMachineryData->id; ?>">
                                            <td data-title="<?= $this->lang->line('s_no') ?>"><span class="manpower_machinery_sr"><?php echo $i; ?> </span></td>
                                            <td data-title="<?= $this->lang->line('date') ?>" class="text-left"><?php echo date('d-m-Y',strtotime($ManpowerMachineryData->manpower_machinery_date)); ?> </td>
                                            <td data-title="<?= $this->lang->line('no_of_manpower') ?>" class="text-left"><?php echo $ManpowerMachineryData->no_of_manpower; ?> </td>
                                            <td data-title="<?= $this->lang->line('no_of_machinery') ?>" class="text-left"><?php echo $ManpowerMachineryData->no_of_machinery; ?> </td>
                                            <td data-title="<?= $this->lang->line('manpower_machinery_remark') ?>" class="text-left"><?php echo $ManpowerMachineryData->manpower_machinery_remark; ?> </td>
                                            <td data-title="<?= $this->lang->line('created_date') ?>" class="text-left"><?php echo date('d-m-Y H:i', strtotime($ManpowerMachineryData->updated_on)); ?> </td>
                                            <td data-title="<?= $this->lang->line('action') ?>">
											<a class="text-warning editManpowerMachineryBtn" href="javascript:void(0)" 
											data-manpower_machinery_id="<?= $ManpowerMachineryData->id; ?>"
                                            data-manpower_machinery_date="<?= date('d-m-Y',strtotime($ManpowerMachineryData->manpower_machinery_date)); ?>"
                                            data-no_of_manpower="<?= $ManpowerMachineryData->no_of_manpower; ?>"
                                            data-no_of_machinery="<?= $ManpowerMachineryData->no_of_machinery; ?>"
                                            data-manpower_machinery_remark="<?= $ManpowerMachineryData->manpower_machinery_remark; ?>">
                                            <i class="fas fa-edit"></i>Update
                                        </a>
											</td>
                                        </tr>
                                <?php }
                                }{ ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No data available</td>
                            </tr>
                        <?php } ?>
                            </tbody>
                        </table>
                         
                    </div>
                </div>
            </div> 
    <div class="row">
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" "> <?= $this->lang->line('date') ?></label>
                <div class="inputFields">
                   <div class="input-daterange input-group position-relative" data-provide="datepicker">
                        <input type="text" class="form-control text-left" name="manpower_machinery_date" id="manpower_machinery_date" value="" readonly>
                        <span class="fa fa-calendar"></span>
                    </div>
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">
                <label class="form-label" for=" "> <?= $this->lang->line('no_of_manpower') ?></label>
                <div class="inputFields">
                    <input type="text" onkeypress="onlynumeric(event)" class="form-control" name="no_of_manpower" id="no_of_manpower" value="" onkeypress="onlynumeric(event)">
					<input type="hidden" name="manpower_machinery_id" id="manpower_machinery_id">
					<input type="hidden" name="action_manpower_machinery" id="action_manpower_machinery" value="Add Manpower Machinery" />
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->

		<div class="col-lg-4 col-sm-6 col-12">
            <div class="form-group">        
                <label class="form-label" for=" "> <?= $this->lang->line('no_of_machinery') ?></label>
                <div class="inputFields">
                      <input type="text" onkeypress="onlynumeric(event)" class="form-control" name="no_of_machinery" id="no_of_machinery" value="" onkeypress="onlynumeric(event)" >
                </div>
            </div>
            <!-- ./form-group -->
        </div>
        <!-- ./col -->
        <div class="col-lg-12">
			<div class="form-group">
				<label class="form-label" for=" "> <?= $this->lang->line('manpower_machinery_remark') ?></label>
				<div class="inputFields">
					<textarea id="manpower_machinery_remark" name="manpower_machinery_remark" class="form-control full-size-textarea" 
						onkeyup="leftTrim(this)"
						rows="4"></textarea>
					<span id="error_manpower_machinery_remark" class="text-danger"></span>
				</div>
			</div> 
		</div>

		<?php if (isset($project) && !empty($project)) { ?>
			<div class="col-md-12">
				<div class="btn-toolbar justify-content-end">
					<button type="button" id="submitManpowerMachinery" class="btn btn-primary">Submit Manpower & Machinery</button>
				</div>
			</div>
		<?php } ?> 
    </div>
    <!-- ./row --> 
</div>
