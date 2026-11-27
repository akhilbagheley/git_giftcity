<button type="button" id="btnReset" class="btn btn-secondary exportPDF">Export PDF</button>
 <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                    <thead>
                                        <tr>
                                            <th width="6%" class="text-center"><?= $this->lang->line('s_no'); ?>.</th>
                                            <!-- <th class="text-left" width="20%">District(s)</th> -->
                                            <th class="text-left" width="20%">Agency Name</th>
                                            <th width="">Project Name</th>

                                            <th width="">Work Order Date</th>
                                            <th width="">Days Since WO</th>
                                            <th width="">Agreement Date</th>
                                            <th width="">Days Since Agreement</th>
                                            <th width="">Actual Physical Progress</th>
                                            <th width="">Expected Physical Progress</th>

                                            <th class="text-center">Uploaded By PMIS</th>
                                            <th class="text-center" width="13%">Uploaded By Mobile</th>
                                            <th class="text-center">Uploaded In Activity</th>

                                            <th class="text-center">Total Photos</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ajax_list">

                                        <?php if (isset($dataList) && !empty($dataList)) {
                                            $i = 1;
                                            foreach ($dataList as $user) { ?>
                                                <tr class="text-left ">
                                                    <td class="text-center"><?= $i ?> </td>
                                                    <?php
                                                    $user->districtNames = '';
                                                    $getDistrictIDS = (!empty($user->project_districts_id) && $user->project_districts_id!='')?explode(",",$user->project_districts_id):[];
                                                    if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                                        foreach($getDistrictIDS as $dkey=>$district){
                                                            if($dkey==0){
                                                                $user->districtNames .=getDistrictName($district);
                                                            }else{
                                                                $user->districtNames .=", ".getDistrictName($district);
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    <!-- <td class="text-left"><?= $user->districtNames ?></td> -->
                                                    <td class="text-left"><?= $user->agency_name ?></td>
                                                    <td width="15%" class="text-center"><?= $user->project_title ?></td>



                                                    <td class="text-center"><?= ($user->work_order_issued_date!='' && $user->work_order_issued_date!='1970-01-01' && $user->work_order_issued_date!='0000-00-00')?date('d-m-Y',strtotime($user->work_order_issued_date)):'' ?></td>
                                                    <td class="text-center"><?= ($user->work_order_issued_date!='' && $user->work_order_issued_date!='1970-01-01' && $user->work_order_issued_date!='0000-00-00')?getDaysBetween2Dates($user->work_order_issued_date,date('Y-m-d')):'' ?></td>

                                                    <td class="text-center"><?= ($user->agreement_date!='' && $user->agreement_date!='1970-01-01' && $user->agreement_date!='0000-00-00')?date('d-m-Y',strtotime($user->agreement_date)):'' ?></td>
                                                    <td class="text-center"><?= ($user->agreement_date!='' && $user->agreement_date!='1970-01-01' && $user->agreement_date!='0000-00-00')?getDaysBetween2Dates($user->agreement_date,date('Y-m-d')):'' ?></td>

                                                    <td class="text-center"><?= $user->physical_progress ?></td>
                                                    <td class="text-center"><?= $user->requiredPhysicalPercentage ?></td>

                                                    <td class="text-center"><?= $user->uploadedByPMIS ?></td>
                                                    <td class="text-center"><?= $user->uploadedByMobile ?></td>
                                                    <td class="text-center"><?= $user->uploadedInActivityTotal ?></td>
                                                    <?php
                                                    $total =$user->uploadedByPMIS + $user->uploadedByMobile + $user->uploadedInActivityTotal;
                                                    ?>



                                                    <td class="text-center"><?= $total ?></td>
                                                </tr>
                                        <?php $i++;
                                            }
                                        } ?>

                                    </tbody>
                                </table>