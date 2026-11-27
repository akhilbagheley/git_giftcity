                    <style>
                        #user-privilege .modal-dialog {
                            width: calc(100% - 32px);
                            max-width: 1200px;
                            margin: 16px auto;
                        }

                        #user-privilege .modal-content {
                            display: flex;
                            height: calc(100vh - 32px);
                            max-height: calc(100vh - 32px);
                            flex-direction: column;
                            overflow: hidden;
                        }

                        #user-privilege .modal-content>form {
                            display: flex;
                            min-height: 0;
                            flex: 1 1 auto;
                            flex-direction: column;
                            overflow: hidden;
                        }

                        #user-privilege .modal-body {
                            display: flex;
                            min-height: 0;
                            flex: 1 1 auto;
                            flex-direction: column;
                            overflow: hidden;
                            padding: 14px 16px 0;
                            background: #f4f7fb;
                        }

                        #user-privilege .privilege-modal-header {
                            min-height: 58px;
                            padding: 8px 14px;
                            border: 0;
                            background: linear-gradient(110deg, #0752a5 0%, #0879c9 58%, #0b5db3 100%);
                        }

                        #user-privilege .privilege-modal-heading {
                            display: flex;
                            align-items: center;
                            gap: 10px;
                        }

                        #user-privilege .privilege-header-icon {
                            display: inline-flex;
                            width: 30px;
                            height: 30px;
                            flex: 0 0 30px;
                            align-items: center;
                            justify-content: center;
                            border: 1px solid rgba(255, 255, 255, 0.3);
                            border-radius: 50%;
                            color: #fff;
                            background: rgba(255, 255, 255, 0.15);
                        }

                        #user-privilege .privilege-modal-header .modal-title {
                            margin: 0;
                            color: #fff;
                            font-size: 15px;
                            line-height: 1.2;
                        }

                        #user-privilege .privilege-modal-header small {
                            display: block;
                            margin-top: 2px;
                            color: rgba(255, 255, 255, 0.78);
                            font-size: 10px;
                        }

                        #user-privilege .privilege-modal-header .close {
                            color: #fff;
                            font-size: 24px;
                            text-shadow: none;
                        }

                        #user-privilege .list-item-data {
                            grid-template-columns: repeat(3, minmax(0, 1fr));
                            gap: 0;
                            min-height: 70px;
                            flex: 0 0 auto;
                            margin-bottom: 12px !important;
                            padding: 0;
                            overflow: hidden;
                            border: 1px solid #d7e1ee;
                            border-radius: 6px;
                            background: #fff;
                            box-shadow: 0 2px 8px rgba(32, 63, 105, 0.06);
                            list-style: none;
                        }

                        #user-privilege .list-item-data>li {
                            display: flex;
                            min-width: 0;
                            min-height: 68px;
                            flex-direction: column;
                            justify-content: center;
                            padding: 10px 14px;
                            border-right: 1px solid #e3e9f1;
                        }

                        #user-privilege .list-item-data>li:last-child {
                            border-right: 0;
                        }

                        #user-privilege .list-item-data>li.full-width {
                            grid-column: auto;
                        }

                        #user-privilege .list-item-label {
                            margin-bottom: 2px;
                            color: #637083;
                            font-size: 12px;
                            font-weight: 600;
                        }

                        #user-privilege .list-item-value {
                            overflow: hidden;
                            color: #172338;
                            font-size: 14px;
                            font-weight: 600;
                            text-overflow: ellipsis;
                            white-space: nowrap;
                        }

                        #user-privilege .privilege-access-srollbar {
                            max-height: none;
                            min-height: 0;
                            flex: 1 1 auto;
                            overflow-y: auto !important;
                            overscroll-behavior: contain;
                            padding: 2px 6px 12px 0;
                            scrollbar-color: #9fb3ca #e9eef5;
                            scrollbar-width: thin;
                        }

                        #user-privilege .privilege-access-srollbar::-webkit-scrollbar {
                            width: 7px;
                        }

                        #user-privilege .privilege-access-srollbar::-webkit-scrollbar-track {
                            border-radius: 6px;
                            background: #e9eef5;
                        }

                        #user-privilege .privilege-access-srollbar::-webkit-scrollbar-thumb {
                            border-radius: 6px;
                            background: #9fb3ca;
                        }

                        #user-privilege .privilege-access-srollbar fieldset {
                            min-width: 0;
                            margin: 0;
                            padding: 0;
                            border: 0;
                        }

                        #user-privilege .card-privilege {
                            margin-bottom: 8px;
                            overflow: hidden;
                            border: 1px solid #d4dfec;
                            border-radius: 6px;
                            background: #fff;
                            box-shadow: 0 1px 3px rgba(32, 63, 105, 0.05);
                        }

                        #user-privilege .header-privilege {
                            padding: 7px 10px;
                            border-bottom-width: 1px;
                            border-bottom-color: #c5d8ee;
                            background: #e8f1f8;
                        }

                        #user-privilege .header-privilege>label::before {
                            content: "\f00a";
                            margin-right: 7px;
                            color: #1473c9;
                            font-family: "Font Awesome 5 Free";
                            font-size: 11px;
                            font-weight: 900;
                        }

                        #user-privilege .header-privilege>label strong {
                            color: #334154;
                            font-size: 14px;
                        }

                        #user-privilege .card-privilege .card-privilege-module {
                            grid-template-columns: repeat(6, minmax(0, 1fr));
                            gap: 6px;
                            padding: 7px;
                        }

                        #user-privilege .card-privilege .card-privilege-module>li {
                            min-width: 0;
                            min-height: 30px;
                            overflow: hidden;
                        }

                        #user-privilege .card-privilege-module>li>label {
                            width: 100%;
                            min-height: 30px;
                            padding: 5px 5px 5px 28px;
                            overflow: hidden;
                            border: 1px solid #e0e7f0;
                            border-radius: 5px;
                            color: #273448;
                            background: #fff;
                            font-size: 11px;
                            line-height: 1.35;
                            text-overflow: ellipsis;
                            white-space: nowrap;
                        }

                        #user-privilege .card-privilege-module>li>label:hover {
                            border-color: #b7cde5;
                            background: #f7fbff;
                        }

                        #user-privilege .privilege-count {
                            margin-left: auto;
                            padding: 2px 7px;
                            border-radius: 10px;
                            color: #32689d;
                            background: #dceaf7;
                            font-size: 10px;
                            font-weight: 700;
                        }

                        #user-privilege .privilege-access-srollbar fieldset>.row>.bg-light>label {
                            display: flex;
                            align-items: center;
                            margin: 0;
                        }

                        #user-privilege .privilege-access-srollbar>.col-md-12 {
                            padding-right: 0;
                            padding-left: 0;
                        }

                        #user-privilege .privilege-access-srollbar fieldset>.row {
                            display: grid;
                            grid-template-columns: repeat(6, minmax(0, 1fr));
                            gap: 6px;
                            margin: 0 0 8px;
                            padding: 7px;
                            border: 1px solid #d4dfec;
                            border-radius: 6px;
                            background: #fff;
                        }

                        #user-privilege .privilege-access-srollbar fieldset>.row>.bg-light {
                            grid-column: 1 / -1;
                            margin: -7px -7px 7px !important;
                            padding: 7px 10px !important;
                            border-bottom: 1px solid #c5d8ee;
                            background: #e8f1f8 !important;
                        }

                        #user-privilege .privilege-access-srollbar fieldset>.row>[class*="col-sm-"] {
                            width: auto;
                            max-width: none;
                            padding: 0;
                        }

                        #user-privilege .privilege-access-srollbar fieldset>.row>[class*="col-sm-"]:not(.bg-light) label {
                            width: 100%;
                            min-height: 30px;
                            margin-bottom: 7px;
                            padding: 5px 5px 5px 28px;
                            overflow: hidden;
                            border: 1px solid #e0e7f0;
                            border-radius: 5px;
                            background: #fff;
                            font-size: 11px;
                            text-overflow: ellipsis;
                            white-space: nowrap;
                        }

                        #user-privilege .modal-footer {
                            flex: 0 0 auto;
                            margin-top: 0;
                            padding: 12px 16px;
                            border-top: 1px solid #dde4ee;
                            background: #fff;
                            box-shadow: 0 -3px 10px rgba(32, 63, 105, 0.05);
                        }

                        #user-privilege .modal-footer .btn {
                            min-width: 96px;
                            border-radius: 5px;
                            font-weight: 600;
                        }

                        @media (max-width: 991px) {
                            #user-privilege .card-privilege .card-privilege-module,
                            #user-privilege .privilege-access-srollbar fieldset>.row {
                                grid-template-columns: repeat(3, minmax(0, 1fr));
                            }
                        }

                        @media (max-width: 767px) {
                            #user-privilege .modal-dialog {
                                width: calc(100% - 16px);
                                margin: 8px auto;
                            }

                            #user-privilege .modal-content {
                                height: calc(100vh - 16px);
                                max-height: calc(100vh - 16px);
                            }

                            #user-privilege .list-item-data {
                                grid-template-columns: 1fr;
                            }

                            #user-privilege .list-item-data>li {
                                border-right: 0;
                                border-bottom: 1px solid #e3e9f1;
                            }

                            #user-privilege .list-item-data>li:last-child {
                                border-bottom: 0;
                            }

                            #user-privilege .card-privilege .card-privilege-module {
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                            }

                            #user-privilege .privilege-access-srollbar fieldset>.row {
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                            }
                        }

                        @media (max-width: 480px) {
                            #user-privilege .card-privilege .card-privilege-module,
                            #user-privilege .privilege-access-srollbar fieldset>.row {
                                grid-template-columns: 1fr;
                            }
                        }
                    </style>


                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->cm_dashboard == 1 || $login_user_privilege->ps_dashboard == 1 || $login_user_privilege->officer_dashboard_menu == 1  || $login_user_privilege->simhasth_fund_dashboard == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (
                                                                                                                !empty($user) &&
                                                                                                                $user->user_id == $this->session->userdata('cv_user_id')
                                                                                                            ) echo
                                                                                                            "disabled"; ?> /><strong> Dashboard</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->cm_dashboard == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="cm_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->cm_dashboard == 1) echo "checked"; ?>>CM Dashboard</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->ps_dashboard == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="ps_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->ps_dashboard == 1) echo "checked"; ?>> PS Dashboard</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->officer_dashboard_menu == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="officer_dashboard_menu" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && ($user_privilege->officer_dashboard_menu == 1 || $user_privilege->officer_dashboard == 1)) echo "checked"; ?>> Officer's Dashboard</label>

                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->simhasth_fund_dashboard == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="simhasth_fund_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->simhasth_fund_dashboard == 1) echo "checked"; ?>>  Fund Dashboard</label>

                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->atr_dashboard == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="atr_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->atr_dashboard == 1) echo "checked"; ?>>Inspection(ATR) Dashboard</label>

                                                            </li>
                                                        <?php } ?>



                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>


                                        <!-- tasks Access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_task == 1 || $login_user_privilege->edit_task == 1 || $login_user_privilege->delete_task == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (
                                                                                                                !empty($user) &&
                                                                                                                $user->user_id == $this->session->userdata('cv_user_id')
                                                                                                            ) echo
                                                                                                            "disabled"; ?> /><strong> Task</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_task == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_task == 1) echo "checked"; ?>> Add Task</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->edit_task == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="edit_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->edit_task == 1) echo "checked"; ?>> Edit Task</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->delete_task == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="delete_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->delete_task == 1) echo "checked"; ?>> Delete Task</label>

                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>


                                        <!-- activity access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_activity == 1 || $login_user_privilege->edit_activity == 1 || $login_user_privilege->delete_activity == 1 || $login_user_privilege->increase_progress == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Activity </strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_activity == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_activity" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_activity == 1) echo "checked"; ?>> Add Activity</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->edit_activity == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="edit_activity" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->edit_activity == 1) echo "checked"; ?>> Edit Activity</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->delete_activity == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="delete_activity" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->delete_activity == 1) echo "checked"; ?>> Delete Activity</label>

                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->decrease_progress == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="decrease_progress" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->decrease_progress == 1) echo "checked"; ?>> Decrease Progress</label>

                                                            </li>

                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>

                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_update_project_plan == 1 || $login_user_privilege->update_physical_progress == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Project Plan</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_update_project_plan == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_update_project_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_update_project_plan == 1) echo "checked"; ?>>Add/Update Project Plan</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->update_physical_progress == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_physical_progress" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->update_physical_progress == 1) echo "checked"; ?>>Update Physical Progress</label>
                                                            </li>
                                                        <?php } ?>

                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>


                                        <!-- agency access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_agency == 1 || $login_user_privilege->update_agency == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Agency</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_agency == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_agency" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_agency == 1) echo "checked"; ?>> Add Agency</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->update_agency == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_agency" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->update_agency == 1) echo "checked"; ?>> Update Agency</label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>

                                        <!-- project Access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_project == 1 || $login_user_privilege->update_project == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Monitoring</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_project" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project == 1) echo "checked"; ?>> Add Project</label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->update_project == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_project" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->update_project == 1) echo "checked"; ?>> Update Project </label>
                                                            </li>
                                                        <?php }
                                                        ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->update_project_feature == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_project_feature" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->update_project_feature) && $user_privilege->update_project_feature == 1) echo "checked"; ?>> Update Project features</label>
                                                            </li>
                                                        <?php }
                                                        ?>
                                                        <!-- section project approval-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_approval == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_approval" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_approval == 1) echo "checked"; ?>> Project Approval</label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- end project approvals-->

                                                        <!-- section Details project Report-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_detailed_report == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_detailed_report" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_detailed_report == 1) echo "checked"; ?>> Details Project Report</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end Details project Report-->

                                                        <!-- section land Acquisition-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_land_acquisition == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_land_acquisition" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_land_acquisition == 1) echo "checked"; ?>> Land Acquisition</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section land Acquisition-->

                                                        <!-- section Tech Administrative Approval-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_tech_adminstrative == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_tech_adminstrative" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_tech_adminstrative == 1) echo "checked"; ?>> Tech Administrative Approval</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section Tech Administrative Approval-->

                                                        <!-- section Tender process-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_tender == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_tender" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_tender == 1) echo "checked"; ?>> Tender process</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section Tender process-->

                                                        <!-- section work process-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_work_process == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_work_process" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_work_process == 1) echo "checked"; ?>> Work Process</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section work process-->

                                                        <!-- section fund breakup-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_fund_breakup == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_fund_breakup" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_fund_breakup == 1) echo "checked"; ?>> Fund Breakup</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section fund breakup-->

                                                        <!-- section project Dependencies-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_dependencies == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_dependencies" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_dependencies == 1) echo "checked"; ?>> Project Dependencies</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section project Dependencies-->

                                                        <!-- section contact information-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_contact_info == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_contact_info" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_contact_info == 1) echo "checked"; ?>> Contact Information</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section contact information-->

                                                        <!-- section project location and cordinatres-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_location_coordinate == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_location_coordinate" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_location_coordinate == 1) echo "checked"; ?>> Project Location / Cordinates</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section project location and cordinatres-->

                                                        <!-- section other project dependencies-->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_oth_dependencies == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_project_oth_dependencies" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_project_oth_dependencies == 1) echo "checked"; ?>> Other Project Dependencies</label>
                                                            </li>
                                                        <?php } ?>
                                                        <!-- end section other project dependencies-->


                                                        <?php if ($login_user_privilege && $login_user_privilege->project_remarks == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="project_remarks" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_remarks) && $user_privilege->project_remarks == 1) echo "checked"; ?>> Project Remrks</label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->project_docuemnts == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="project_docuemnts" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_docuemnts) && $user_privilege->project_docuemnts == 1) echo "checked"; ?>> Project Documents</label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->project_photos == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="project_photos" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_photos) && $user_privilege->project_photos == 1) echo "checked"; ?>> Project Photos</label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->project_nocs == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="project_nocs" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_nocs) && $user_privilege->project_nocs == 1) echo "checked"; ?>> Project NOC's</label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->project_is_critical_input == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="project_is_critical_input" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->project_is_critical_input) && $user_privilege->project_is_critical_input == 1) echo "checked"; ?>> Project Critical Update</label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>

                                        <!-- user Access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_user == 1 || $login_user_privilege->update_user == 1 || $login_user_privilege->delete_user == 1)) { ?>

                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> User</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_user == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_user" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_user == 1) echo "checked"; ?>> Add User</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->update_user == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_user" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->update_user == 1) echo "checked"; ?>> Update User</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->delete_user == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="delete_user" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->delete_user == 1) echo "checked"; ?>> Delete User</label>
                                                            </li>

                                                        <?php }  ?>

                                                        <!-- <//?php if ($login_user_privilege && $login_user_privilege->delete_user == 1) { ?> -->
                                                        <li>
                                                            <label><input type="checkbox" value="1" class="children" name="create_contractor" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && isset($user_privilege->create_contractor) && $user_privilege->create_contractor == 1) echo "checked"; ?>> Create Contractor</label>
                                                        </li>
                                                        <!-- <//?php }  ?> -->
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>

                                        <!-- Category Access -->

                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_category == 1 || $login_user_privilege->update_category == 1 || $login_user_privilege->delete_category == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Category</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if (!empty($login_user_privilege) && $login_user_privilege->add_category == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege) && $user_privilege->add_category == 1) echo "checked"; ?>> Add Category</label>
                                                            </li>
                                                        <?php }
                                                        if (!empty($login_user_privilege) && $login_user_privilege->update_category == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege) && $user_privilege->update_category == 1) echo "checked"; ?>> Update Category</label>
                                                            </li>
                                                        <?php }
                                                        if (!empty($login_user_privilege) && $login_user_privilege->delete_category == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="delete_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege) && $user_privilege->delete_category == 1) echo "checked"; ?>> Delete Category</label>
                                                            </li>
                                                        <?php }  ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>
                                        <!--end Category -->

                                        <!-- Stage Access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_stage == 1 || $login_user_privilege->update_stage == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Stage</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_stage == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_stage" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_stage == 1) echo "checked"; ?>> Add Stage</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->update_stage == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_stage" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->update_stage == 1) echo "checked"; ?>> Update Stage</label>
                                                            </li>
                                                        <?php }  ?>
                                                    </ul>
                                                </div>
                                            </fieldset>


                                        <?php } ?>

                                        <!-- TTS Access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->create_tts_task == 1 || $login_user_privilege->update_tts_task == 1 || $login_user_privilege->delete_tts_task == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> ATS</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->create_tts_task == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="create_tts_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->create_tts_task == 1) echo "checked"; ?>> Create Ticket</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->update_tts_task == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="update_tts_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->update_tts_task == 1) echo "checked"; ?>> Update Ticket</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->delete_tts_task == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="delete_tts_task" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->delete_tts_task == 1) echo "checked"; ?>> Delete Ticket</label>
                                                            </li>

                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>

                                        <!-- DMS Access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->view_dms == 1 || $login_user_privilege->download_dms == 1 || $login_user_privilege->add_dms == 1)) { ?>

                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> DMS</strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_dms == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_dms" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_dms == 1) echo "checked"; ?>> Add DMS</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->view_dms == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="view_dms" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->view_dms == 1) echo "checked"; ?>> View DMS</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->download_dms == 1) { ?>
                                                            <!-- <li>
                                                                <label><input type="checkbox" value="1" class="children" name="download_dms" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->download_dms == 1) echo "checked"; ?>> Download DMS</label>
                                                                </li> -->

                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>



                                        <?php } ?>

                                        <!-- Invoice Access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->invoice_dashboard == 1 || $login_user_privilege->add_invoice == 1 || $login_user_privilege->edit_invoice == 1 || $login_user_privilege->process_invoice == 1 || $login_user_privilege->delete_invoice == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Invoice </strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->invoice_dashboard == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="invoice_dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->invoice_dashboard == 1) echo "checked"; ?>>Invoice Dashoard</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->add_invoice == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="add_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_invoice == 1) echo "checked"; ?>>Add Invoice</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->edit_invoice == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="edit_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->edit_invoice == 1) echo "checked"; ?>> Edit Invoice</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->process_invoice == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="process_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->process_invoice == 1) echo "checked"; ?>> Process Invoice</label>
                                                            </li>

                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->delete_invoice == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="delete_invoice" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->delete_invoice == 1) echo "checked"; ?>>Delete Invoice</label>
                                                            </li>

                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>


                                        <?php if (!empty($login_user_privilege) && (
                                            (isset($login_user_privilege->add_tpi) && $login_user_privilege->add_tpi == 1) ||
                                            (isset($login_user_privilege->delete_tpi) && $login_user_privilege->delete_tpi == 1) ||
                                            (isset($login_user_privilege->add_tp_qa_plan) && $login_user_privilege->add_tp_qa_plan == 1) ||
                                            (isset($login_user_privilege->edit_tp_qa_plan) && $login_user_privilege->edit_tp_qa_plan == 1) ||
                                            (isset($login_user_privilege->delete_tp_qa_plan) && $login_user_privilege->delete_tp_qa_plan == 1) ||
                                            (isset($login_user_privilege->add_tp_qa_category) && $login_user_privilege->add_tp_qa_category == 1) ||
                                            (isset($login_user_privilege->add_tp_qa_map_project_cat) && $login_user_privilege->add_tp_qa_map_project_cat == 1)
                                        )) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label>
                                                            <input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                            <strong> Third Party Inspector & Quality Audit </strong>
                                                        </label>
                                                    </div>
                                                    <ul class="card-privilege-module">

                                                        <!-- 1. Add Third Party Quality Audit Plan -->
                                                        <?php if ($login_user_privilege && isset($login_user_privilege->add_tp_qa_plan) && $login_user_privilege->add_tp_qa_plan == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_tp_qa_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tp_qa_plan) && $user_privilege->add_tp_qa_plan == 1) echo "checked"; ?>>
                                                                    Add Third Party Quality Audit Plan
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- 2. Edit Third Party Quality Audit Plan (NEW) -->
                                                        <?php if ($login_user_privilege && isset($login_user_privilege->edit_tp_qa_plan) && $login_user_privilege->edit_tp_qa_plan == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="edit_tp_qa_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->edit_tp_qa_plan) && $user_privilege->edit_tp_qa_plan == 1) echo "checked"; ?>>
                                                                    Edit Third Party Quality Audit Plan
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- 3. Delete Third Party Quality Audit Plan (NEW) -->
                                                        <?php if ($login_user_privilege && isset($login_user_privilege->delete_tp_qa_plan) && $login_user_privilege->delete_tp_qa_plan == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="delete_tp_qa_plan" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->delete_tp_qa_plan) && $user_privilege->delete_tp_qa_plan == 1) echo "checked"; ?>>
                                                                    Delete Third Party Quality Audit Plan
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- 4. Add Quality Audit Category -->
                                                        <?php if ($login_user_privilege && isset($login_user_privilege->add_tp_qa_category) && $login_user_privilege->add_tp_qa_category == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_tp_qa_category" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tp_qa_category) && $user_privilege->add_tp_qa_category == 1) echo "checked"; ?>>
                                                                    Add Quality Audit Category
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- 5. Add Quality Audit Category Map Project -->
                                                        <?php if ($login_user_privilege && isset($login_user_privilege->add_tp_qa_map_project_cat) && $login_user_privilege->add_tp_qa_map_project_cat == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_tp_qa_map_project_cat" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tp_qa_map_project_cat) && $user_privilege->add_tp_qa_map_project_cat == 1) echo "checked"; ?>>
                                                                    Add Quality Audit Category Map Project
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- 6. Add TPI Report -->
                                                        <?php if ($login_user_privilege && isset($login_user_privilege->add_tpi) && $login_user_privilege->add_tpi == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_tpi" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->add_tpi) && $user_privilege->add_tpi == 1) echo "checked"; ?>>
                                                                    Add TPI Report
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- 7. Delete TPI Report -->
                                                        <?php if ($login_user_privilege && isset($login_user_privilege->delete_tpi) && $login_user_privilege->delete_tpi == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" value="1" class="children" name="delete_tpi" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege->delete_tpi) && $user_privilege->delete_tpi == 1) echo "checked"; ?>>
                                                                    Delete TPI Report
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>

                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->view_report == 1 || $login_user_privilege->download_report == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Reports </strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->view_report == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="view_report" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->view_report == 1) echo "checked"; ?>>View Reports</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->download_report == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="download_report" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->download_report == 1) echo "checked"; ?>> Download Reports</label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>

                                        <fieldset>
                                            <div class="card-privilege">
                                                <div class="header-privilege">
                                                    <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> Delay Monitoring </strong></label>
                                                </div>
                                                <ul class="card-privilege-module">
                                                    <li>
                                                        <label><input type="checkbox" class="children" value="1" name="view_delay_monitoring" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->view_delay_monitoring)) echo "checked"; ?>> View Delay Monitoring</label>
                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" class="children" value="1" name="add_delay_monitoring_remark" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->add_delay_monitoring_remark)) echo "checked"; ?>> Add Delay Monitoring Remark</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </fieldset>

                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->view_mom == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label><input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong> MoM </strong></label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->view_mom == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" class="children" value="1" name="view_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->view_mom == 1) echo "checked"; ?>> View MoM</label>
                                                            </li>
                                                        <?php }
                                                        if ($login_user_privilege && $login_user_privilege->add_mom == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="add_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->add_mom == 1) echo "checked"; ?>> Add MoM</label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->edit_mom == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="edit_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->edit_mom == 1) echo "checked"; ?>> Edit MoM</label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->delete_mom == 1) { ?>
                                                            <li>
                                                                <label><input type="checkbox" value="1" class="children" name="delete_mom" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->delete_mom == 1) echo "checked"; ?>> Delete MoM</label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>

                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->inspection == 1)) { ?>
                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                                <strong> Inspection Module </strong>
                                                            </label>
                                                        </div>

                                                        <?php if ($login_user_privilege->inspection == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="inspection"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->inspection == 1) echo "checked"; ?>>
                                                                    Inspection
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->add_new_inspection == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_new_inspection"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_new_inspection == 1) echo "checked"; ?>>
                                                                    Add New Inspection
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->allotted_inspection == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="allotted_inspection"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->allotted_inspection == 1) echo "checked"; ?>>
                                                                    Allotted Inspection
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->submit_inspection_report == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="submit_inspection_report"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->submit_inspection_report == 1) echo "checked"; ?>>
                                                                    Submit Inspection Report
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->project_wise_inspection_summary == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="project_wise_inspection_summary"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->project_wise_inspection_summary == 1) echo "checked"; ?>>
                                                                    Project Wise Inspection Summary
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->officer_wise_inspection_summary == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="officer_wise_inspection_summary"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->officer_wise_inspection_summary == 1) echo "checked"; ?>>
                                                                    Officer Wise Inspection Summary
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->action_taken_inspection == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="action_taken_inspection"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->action_taken_inspection == 1) echo "checked"; ?>>
                                                                    Action Taken
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->action_taken_approval_inspection == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="action_taken_approval_inspection"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->action_taken_approval_inspection == 1) echo "checked"; ?>>
                                                                    Action Taken Approval
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->action_taken_inspection_review == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="action_taken_inspection_review"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->action_taken_inspection_review == 1) echo "checked"; ?>>
                                                                    Action Taken Inspection Review
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->action_taken_closure == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="action_taken_closure"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->action_taken_closure == 1) echo "checked"; ?>>
                                                                    Action Taken Closure
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                    </div>
                                                </fieldset>
                                            </div>
                                        <?php } ?>


                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->view_map == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label>
                                                            <input type="checkbox" class="parentInput"
                                                                <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                            <strong>Map</strong>
                                                        </label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege->view_map == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="view_map"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->view_map == 1) echo "checked"; ?>>
                                                                    View Map
                                                                </label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>


                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->projectRanking == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label>
                                                            <input type="checkbox" class="parentInput"
                                                                <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                            <strong>Project Ranking</strong>
                                                        </label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege->projectRanking == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="projectRanking"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->projectRanking == 1) echo "checked"; ?>>
                                                                    View Project Ranking
                                                                </label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>
                                        <?php } ?>

                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->project_list == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label>
                                                            <input type="checkbox" class="parentInput"
                                                                <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                            <strong>Project List</strong>
                                                        </label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege->project_list == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="project_list"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->project_list == 1) echo "checked"; ?>>
                                                                    Project List
                                                                </label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->manuals == 1)) { ?>
                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                                <strong>Manuals</strong>
                                                            </label>
                                                        </div>

                                                        <?php if ($login_user_privilege->manuals == 1) { ?>
                                                            <div class="col-sm-12">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="manuals"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->manuals == 1) echo "checked"; ?>>
                                                                    Manuals
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        <?php } ?>

                                        <?php if (!empty($login_user_privilege) && (isset($user_privilege->view_default_kml) && $login_user_privilege->view_default_kml == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label>
                                                            <input type="checkbox" class="parentInput"
                                                                <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                            <strong>Manage KML</strong>
                                                        </label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <?php if (isset($user_privilege->view_default_kml) && $login_user_privilege->view_default_kml == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="view_default_kml"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege->view_default_kml) && $user_privilege->view_default_kml == 1) echo "checked"; ?>>
                                                                    View Default KML List
                                                                </label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege->add_default_kml == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_default_kml"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_default_kml == 1) echo "checked"; ?>>
                                                                    Add Default KML
                                                                </label>
                                                            </li>
                                                        <?php } ?>



                                                        <?php if ($login_user_privilege->edit_default_kml == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="edit_default_kml"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->edit_default_kml == 1) echo "checked"; ?>>
                                                                    Edit Default KML
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->delete_default_kml == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="delete_default_kml"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->delete_default_kml == 1) echo "checked"; ?>>
                                                                    Delete Default KML
                                                                </label>
                                                            </li>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege->add_kml_category == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_kml_category"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_kml_category == 1) echo "checked"; ?>>
                                                                    Add KML category
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->edit_kml_category == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="edit_kml_category"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->edit_kml_category == 1) echo "checked"; ?>>
                                                                    Edit KML category
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->delete_kml_category == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="delete_kml_category"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->delete_kml_category == 1) echo "checked"; ?>>
                                                                    Delete KML category
                                                                </label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>





                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->field_testing == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label>
                                                            <input type="checkbox" class="parentInput" value="1" name="field_testing"
                                                                <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                <?php if (isset($user_privilege) && $user_privilege->field_testing == 1) echo "checked"; ?>>
                                                            <strong> Field Testing </strong>
                                                        </label>
                                                    </div>
                                                    <ul class="card-privilege-module">
                                                        <!-- Allot Projects for Testing -->
                                                        <?php if ($login_user_privilege->allot_testing_projects == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="allot_testing_projects"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->allot_testing_projects == 1) echo "checked"; ?>>
                                                                    Allot Projects for Testing
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- View Allotment & Submit Report -->
                                                        <?php if ($login_user_privilege->view_testing_allotment_report == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="view_testing_allotment_report"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->view_testing_allotment_report == 1) echo "checked"; ?>>
                                                                    View Allotment & Submit Report
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <!-- Testing Summary -->
                                                        <?php if ($login_user_privilege->testing_summary == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="testing_summary"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->testing_summary == 1) echo "checked"; ?>>
                                                                    Testing Summary
                                                                </label>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>


                                        <?php

                                        if (!empty($login_user_privilege) && ($login_user_privilege->csr_menu == 1 || $login_user_privilege->csr_add_item == 1 ||
                                            $login_user_privilege->csr_edit_item == 1 || $login_user_privilege->csr_item_list == 1 || $login_user_privilege->csr_sponser_list == 1 || $login_user_privilege->csr_contactus_list == 1)) { ?>

                                            <fieldset>
                                                <div class="card-privilege">
                                                    <div class="header-privilege">
                                                        <label>
                                                            <input type="checkbox" class="parentInput" value="1" name="csr_menu"
                                                                <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                <?php if (isset($user_privilege) && $user_privilege->csr_menu == 1) echo "checked"; ?>>
                                                            <strong> CSR </strong>
                                                        </label>
                                                    </div>

                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege->csr_menu == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="csr_menu"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->csr_menu == 1) echo "checked"; ?>>
                                                                    CSR Menu
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->csr_add_item == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="csr_add_item"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->csr_add_item == 1) echo "checked"; ?>>
                                                                    Add CSR Item
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->csr_edit_item == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="csr_edit_item"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->csr_edit_item == 1) echo "checked"; ?>>
                                                                    Edit CSR Item
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->csr_item_list == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="csr_item_list"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->csr_item_list == 1) echo "checked"; ?>>
                                                                    CSR Item List
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->csr_sponser_list == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="csr_sponser_list"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->csr_sponser_list == 1) echo "checked"; ?>>
                                                                    Sponser List
                                                                </label>
                                                            </li>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege->csr_contactus_list == 1) { ?>
                                                            <li>
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="csr_contactus_list"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->csr_contactus_list == 1) echo "checked"; ?>>
                                                                    Contact Us List
                                                                </label>
                                                            </li>
                                                        <?php } ?>


                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>


                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->dashboard == 1 || $login_user_privilege->officer_dashboard == 1 || $login_user_privilege->tts_admin == 1)) { ?>
                                            <fieldset>
                                                <div class="card-privilege">
                                                    <?php if ($login_user_privilege && $login_user_privilege->dashboard == 1) { ?>
                                                        <div class="header-privilege newclsmat d-none">
                                                            <label class="bolde"><input type="checkbox" value="1" class="children" name="dashboard" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->dashboard == 1) echo "checked"; ?>> Dashboard</label>
                                                        </div>
                                                    <?php } ?>


                                                    <!-- <php if ($login_user_privilege && $login_user_privilege->officer_dashboard == 1) { ?>
                                                        <div class="header-privilege newclsmat">
                                                            <label class="bolde"><input type="checkbox" value="1" class="children" name="officer_dashboard" data-label="" <php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <php if (isset($user_privilege) && $user_privilege->officer_dashboard == 1) echo "checked"; ?>> Officer's Dashboard ss</label>
                                                        </div>
                                                    <php } ?> -->



                                                    <ul class="card-privilege-module">
                                                        <?php if ($login_user_privilege && $login_user_privilege->tts_admin == 1) { ?>
                                                            <li class="d-none">
                                                                <label><input type="checkbox" value="1" class="tts_admin" name="tts_admin" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (isset($user_privilege) && $user_privilege->tts_admin == 1) echo "checked"; ?>> Admin</label>
                                                            </li>
                                                        <?php }  ?>
                                                    </ul>
                                                </div>
                                            </fieldset>

                                        <?php } ?>

                                        <fieldset>
                                            <div class="card-privilege">
                                                <div class="header-privilege">
                                                    <label>
                                                        <input type="checkbox" class="parentInput" <?php if (
                                                                                                        !empty($user) &&
                                                                                                        $user->user_id == $this->session->userdata('cv_user_id')
                                                                                                    ) echo
                                                                                                    "disabled"; ?> /><strong> Demand Prevelige </strong></label>
                                                </div>
                                                <ul class="card-privilege-module">
                                                    <li>
                                                        <label><input type="checkbox" class="children" value="1" name="raised_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->view_demand) && $user_privilege->view_demand == 1) echo "checked"; ?>> View Demand</label>
                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" class="children" value="1" name="raised_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->raised_demand) && $user_privilege->raised_demand == 1) echo "checked"; ?>> Raised Demand</label>
                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" value="1" class="children" name="edit_raised_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->edit_raised_demand) && $user_privilege->edit_raised_demand == 1) echo "checked"; ?>> Edit Raised Demand</label>
                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" value="1" class="children" name="delete_raised_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->delete_raised_demand) && $user_privilege->delete_raised_demand == 1) echo "checked"; ?>> Delete Raised Demand</label>

                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" value="1" class="children" name="process_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->process_demand) && $user_privilege->process_demand == 1) echo "checked"; ?>> Process Demand</label>

                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" value="1" class="children" name="edit_process_demand" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->edit_process_demand) && $user_privilege->edit_process_demand == 1) echo "checked"; ?>> Edit Process Demand</label>

                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" value="1" class="children" name="demand_view_demand_summary" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->demand_view_demand_summary) && $user_privilege->demand_view_demand_summary == 1) echo "checked"; ?>>Demand View Demand Summary</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </fieldset>


                                        <fieldset>
                                            <div class="card-privilege">
                                                <div class="header-privilege">
                                                    <label>
                                                        <input type="checkbox" class="parentInput" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> /><strong>Photo/Video Privileges</strong></label>
                                                </div>
                                                <ul class="card-privilege-module">
                                                    <li>
                                                        <label><input type="checkbox" class="children" value="1" name="view_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->view_photo_video) && $user_privilege->view_photo_video == 1) echo "checked"; ?>> View Photo/Video</label>
                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" class="children" value="1" name="upload_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->upload_photo_video) && $user_privilege->upload_photo_video == 1) echo "checked"; ?>> Upload Photo/Video</label>
                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" value="1" class="children" name="edit_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->edit_photo_video) && $user_privilege->edit_photo_video == 1) echo "checked"; ?>> Edit Photo/Video</label>
                                                    </li>
                                                    <li>
                                                        <label><input type="checkbox" value="1" class="children" name="delete_photo_video" data-label="" <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> <?php if (!empty($user_privilege->delete_photo_video) && $user_privilege->delete_photo_video == 1) echo "checked"; ?>> Delete Photo/Video</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </fieldset>



                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->view_bhumipoojan == 1)) { ?>
                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                                <strong> Bhoomipoojan & Lokarpan </strong>
                                                            </label>
                                                        </div>

                                                        <?php if ($login_user_privilege && $login_user_privilege->view_bhumipoojan == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="view_bhumipoojan"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->view_bhumipoojan == 1) echo "checked"; ?>>
                                                                    View Bhoomipoojan
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->add_bhumipoojan == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_bhumipoojan"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_bhumipoojan == 1) echo "checked"; ?>>
                                                                    Add Bhoomipoojan
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->edit_bhumipoojan == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="edit_bhumipoojan"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->edit_bhumipoojan == 1) echo "checked"; ?>>
                                                                    Edit Bhoomipoojan
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->delete_bhumipoojan == 1) { ?>
                                                            <div class="col-sm-6">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="delete_bhumipoojan"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->delete_bhumipoojan == 1) echo "checked"; ?>>
                                                                    Delete Bhoomipoojan
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        <?php } ?>

                                        <?php if ($this->session->userdata('cv_user_id') == 1) { ?>
                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput" />
                                                                <strong> WhatsApp Notification </strong>
                                                            </label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label>
                                                                <input type="checkbox" class="children" value="1" name="daily_status_report"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                    <?php if (isset($user_privilege) && $user_privilege->daily_status_report == 1) echo "checked"; ?>>
                                                                Daily Status Report
                                                            </label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label>
                                                                <input type="checkbox" class="children" value="1" name="project_photos_notification"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                    <?php if (isset($user_privilege) && $user_privilege->project_photos_notification == 1) echo "checked"; ?>>
                                                                Project Photos Notification
                                                            </label>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>


                                        <?php } ?>


                                        <!-- project review access -->
                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_project_review_menu == 1 || $login_user_privilege->add_project_review_comment == 1 || $login_user_privilege->mark_for_review == 1)) { ?>

                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">
                                                        <!-- Parent Checkbox -->
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                                <strong> Project Review</strong>
                                                            </label>
                                                        </div>

                                                        <!-- Project Review Menu -->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_review_menu == 1) { ?>
                                                            <div class="col-sm-4">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_project_review_menu" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_project_review_menu == 1) echo "checked"; ?>>
                                                                    Project Review Menu
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <!-- Project Review Comment -->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_project_review_comment == 1) { ?>
                                                            <div class="col-sm-4">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_project_review_comment" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_project_review_comment == 1) echo "checked"; ?>>
                                                                    Project Review Comment
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->mark_for_review == 1) { ?>
                                                            <div class="col-sm-4">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="mark_for_review" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->mark_for_review == 1) echo "checked"; ?>>
                                                                    Mark For Review
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->verify_project_plan == 1) { ?>
                                                            <div class="col-sm-4">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="verify_project_plan" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->verify_project_plan == 1) echo "checked"; ?>>
                                                                    Verify Project Plan
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        <?php } ?>




                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->add_review_remark == 1 || $login_user_privilege->edit_review_remark == 1 || $login_user_privilege->delete_review_remark == 1)) { ?>
                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">
                                                        <!-- Parent Checkbox -->
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                                <strong>Remark on Project Review</strong>
                                                            </label>
                                                        </div>

                                                        <!-- Project Review Menu -->
                                                        <?php if ($login_user_privilege && $login_user_privilege->add_review_remark == 1) { ?>
                                                            <div class="col-sm-4">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_review_remark" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_review_remark == 1) echo "checked"; ?>>
                                                                    Add Review Remark
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <!-- Project Review Comment -->
                                                        <?php if ($login_user_privilege && $login_user_privilege->edit_review_remark == 1) { ?>
                                                            <div class="col-sm-4">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="edit_review_remark" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->edit_review_remark == 1) echo "checked"; ?>>
                                                                    Edit Review Remark
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->delete_review_remark == 1) { ?>
                                                            <div class="col-sm-4">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="delete_review_remark" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->delete_review_remark == 1) echo "checked"; ?>>
                                                                    Delete Review Remark
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        <?php } ?>


                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->scn_menu == 1 || $login_user_privilege->add_scn == 1 ||
                                            $login_user_privilege->edit_scn == 1 || $login_user_privilege->delete_scn == 1)) { ?>

                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">

                                                        <!-- Parent Checkbox -->
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                                <strong> Show Cause Notice</strong>
                                                            </label>
                                                        </div>

                                                        <!-- SCN MENU -->
                                                        <?php if ($login_user_privilege->scn_menu == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="scn_menu"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->scn_menu == 1) echo "checked"; ?>>
                                                                    SCN Menu
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <!-- ADD SCN -->
                                                        <?php if ($login_user_privilege->add_scn == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_scn"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_scn == 1) echo "checked"; ?>>
                                                                    Add SCN
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <!-- EDIT SCN -->
                                                        <?php if ($login_user_privilege->edit_scn == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="edit_scn"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->edit_scn == 1) echo "checked"; ?>>
                                                                    Edit SCN
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <!-- DELETE SCN -->
                                                        <?php if ($login_user_privilege->delete_scn == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="delete_scn"
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->delete_scn == 1) echo "checked"; ?>>
                                                                    Delete SCN
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                    </div>
                                                </fieldset>
                                            </div>

                                        <?php } ?>

                                        <?php if (!empty($login_user_privilege) && ($login_user_privilege->instruction_menu == 1 || $login_user_privilege->instruction_complete == 1
                                            || $login_user_privilege->add_instruction == 1 || $login_user_privilege->edit_instruction == 1 || $login_user_privilege->delete_instruction == 1
                                            || $login_user_privilege->view_instruction == 1)) { ?>


                                            <div class="col-md-12 mt-3">
                                                <fieldset>
                                                    <div class="row">

                                                        <!-- Parent Checkbox -->
                                                        <div class="col-sm-12 bg-light pt-2 pb-1 mb-2">
                                                            <label>
                                                                <input type="checkbox" class="parentInput"
                                                                    <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?> />
                                                                <strong> Instruction</strong>
                                                            </label>
                                                        </div>



                                                        <?php if ($login_user_privilege && $login_user_privilege->instruction_menu == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="instruction_menu" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->instruction_menu == 1) echo "checked"; ?>>
                                                                    Instruction Menu
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->add_instruction == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="add_instruction" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->add_instruction == 1) echo "checked"; ?>>
                                                                    Add Instruction
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->edit_instruction == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="edit_instruction" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->edit_instruction == 1) echo "checked"; ?>>
                                                                    Edit Instruction
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->delete_instruction == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="delete_instruction" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->delete_instruction == 1) echo "checked"; ?>>
                                                                    Delete Instruction
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                        <?php if ($login_user_privilege && $login_user_privilege->view_instruction == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="view_instruction" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->view_instruction == 1) echo "checked"; ?>>
                                                                    View Instruction
                                                                </label>
                                                            </div>
                                                        <?php } ?>

                                                        <?php if ($login_user_privilege && $login_user_privilege->instruction_complete == 1) { ?>
                                                            <div class="col-sm-3">
                                                                <label>
                                                                    <input type="checkbox" class="children" value="1" name="instruction_complete" data-label=""
                                                                        <?php if (!empty($user) && $user->user_id == $this->session->userdata('cv_user_id')) echo "disabled"; ?>
                                                                        <?php if (isset($user_privilege) && $user_privilege->instruction_complete == 1) echo "checked"; ?>>
                                                                    Instruction Complete
                                                                </label>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </fieldset>
                                            </div>


                                        <?php } ?>


<script>
(function() {
    function initializePrivilegeFieldsets() {
        var $ = window.jQuery;
        if (!$) {
            return;
        }

        function cleanupPrivilegeFieldsets() {
            if (!$('#user-privilege').is(':visible')) {
                return;
            }

            $('#user-privilege .privilege-access-srollbar fieldset').each(function() {
                var visibleCheckboxCount = $(this).find('input[type="checkbox"]:visible').length;
                $(this).toggleClass('d-none', visibleCheckboxCount === 0);
            });

            updatePrivilegeCounts();
        }

        function updatePrivilegeCounts() {
            $('#user-privilege .privilege-access-srollbar fieldset:visible').each(function() {
                var $fieldset = $(this);
                var $permissions = $fieldset.find('input.children:visible');
                var $heading = $fieldset.find('.header-privilege label, .row>.bg-light>label').first();

                if (!$heading.length || !$permissions.length) {
                    return;
                }

                var $count = $heading.find('.privilege-count');
                if (!$count.length) {
                    $count = $('<span class="privilege-count"></span>').appendTo($heading);
                }
                $count.text($permissions.filter(':checked').length + '/' + $permissions.length);
            });
        }

        cleanupPrivilegeFieldsets();
        $(document).off('shown.bs.modal.privilegeFieldsets', '#user-privilege').on('shown.bs.modal.privilegeFieldsets', '#user-privilege', cleanupPrivilegeFieldsets);
        $(document).off('change.privilegeCounts', '#user-privilege input[type="checkbox"]').on('change.privilegeCounts', '#user-privilege input[type="checkbox"]', updatePrivilegeCounts);
    }

    if (window.jQuery) {
        initializePrivilegeFieldsets();
    } else {
        document.addEventListener('DOMContentLoaded', initializePrivilegeFieldsets, { once: true });
    }
})();
</script>
