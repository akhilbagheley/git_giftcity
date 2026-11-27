TRUNCATE TABLE tbl_agency_fy_amount;
TRUNCATE TABLE tbl_fund_demand;

TRUNCATE TABLE tbl_inspection_action_taken;
TRUNCATE TABLE tbl_inspection_action_taken_documents;
TRUNCATE TABLE tbl_inspection_action_taken_summery;
TRUNCATE TABLE tbl_inspection_summary;


TRUNCATE TABLE tbl_kml;
TRUNCATE TABLE tbl_kml_category;
TRUNCATE TABLE tbl_login_history;
TRUNCATE TABLE tbl_manuals;
TRUNCATE TABLE tbl_master_rod;

TRUNCATE TABLE tbl_meeting;
TRUNCATE TABLE tbl_meeting_documents;

TRUNCATE TABLE tbl_meeting_schedule;
TRUNCATE TABLE tbl_meeting_schedule_user;

TRUNCATE TABLE tbl_notification;
TRUNCATE TABLE tbl_observation_history;

TRUNCATE TABLE tbl_project_invoice_process_report;
TRUNCATE TABLE tbl_project_plan_approval;
TRUNCATE TABLE tbl_project;
TRUNCATE TABLE tbl_project_add_new_call;
TRUNCATE TABLE tbl_project_agency;
TRUNCATE TABLE tbl_project_agency_fund_relase;
TRUNCATE TABLE tbl_project_bhoomipoojan_photos;
TRUNCATE TABLE tbl_project_bhoomipoojan_records;
TRUNCATE TABLE tbl_project_contact_user;
TRUNCATE TABLE tbl_project_dependencies;
TRUNCATE TABLE tbl_project_design_drawing;
TRUNCATE TABLE tbl_project_docs;
TRUNCATE TABLE tbl_project_documents;
TRUNCATE TABLE tbl_project_donar_agency_mapping;
TRUNCATE TABLE tbl_project_features;
TRUNCATE TABLE tbl_project_fund_milestone;
TRUNCATE TABLE tbl_project_fund_milestone_approver;
TRUNCATE TABLE tbl_project_fund_milestone_criteria;
TRUNCATE TABLE tbl_project_input_wise_remark;
TRUNCATE TABLE tbl_project_inspection_allotments;
TRUNCATE TABLE tbl_project_inspection_observations;
TRUNCATE TABLE tbl_project_inspection_reports;
TRUNCATE TABLE tbl_project_invoice;
TRUNCATE TABLE tbl_project_invoice_approver;
TRUNCATE TABLE tbl_project_invoice_donar_agency_payment_release;
TRUNCATE TABLE tbl_project_invoice_log;
TRUNCATE TABLE tbl_project_invoice_paid_milestone;
TRUNCATE TABLE tbl_project_invoice_rejection;
TRUNCATE TABLE tbl_project_invoice_relese_docs;
TRUNCATE TABLE tbl_project_kpis;
TRUNCATE TABLE tbl_project_la_entity_affected;
TRUNCATE TABLE tbl_project_location_mapping;
TRUNCATE TABLE tbl_project_manpower_machinery;

TRUNCATE TABLE tbl_project_noc;
TRUNCATE TABLE tbl_project_photo;
TRUNCATE TABLE tbl_project_plan_approval;
TRUNCATE TABLE tbl_project_profile_photos;
TRUNCATE TABLE tbl_project_progress;


TRUNCATE TABLE tbl_project_progress_history;
TRUNCATE TABLE tbl_project_remark;
TRUNCATE TABLE tbl_project_review_remark;
TRUNCATE TABLE tbl_project_service;
TRUNCATE TABLE tbl_project_stage_mapping;
TRUNCATE TABLE tbl_project_task;
TRUNCATE TABLE tbl_project_task_activity;
TRUNCATE TABLE tbl_project_task_activity_log;
TRUNCATE TABLE tbl_project_task_dependencies;
TRUNCATE TABLE tbl_project_task_floor;
TRUNCATE TABLE tbl_project_task_services;
TRUNCATE TABLE tbl_project_testing_allotments;
TRUNCATE TABLE tbl_project_testing_allotments_reports;
TRUNCATE TABLE tbl_project_testing_report_photos;
TRUNCATE TABLE tbl_project_track;
TRUNCATE TABLE tbl_project_wise_fund_demand_process;
TRUNCATE TABLE tbl_released_inspections;
TRUNCATE TABLE tbl_schedule_agenda;
TRUNCATE TABLE tbl_schedule_presentation;
TRUNCATE TABLE tbl_scn;
TRUNCATE TABLE tbl_support_required;
TRUNCATE TABLE tbl_support_required_log;
TRUNCATE TABLE tbl_task_activity_image_log;
TRUNCATE TABLE tbl_task_activity_timeline_log;
TRUNCATE TABLE tbl_task_activity_video_log;
TRUNCATE TABLE tbl_task_edit_log;
TRUNCATE TABLE tbl_temp_project_allotments;
TRUNCATE TABLE tbl_tender_published_mapping;
TRUNCATE TABLE tbl_timeline_approval;
TRUNCATE TABLE tbl_tpi;
TRUNCATE TABLE tbl_tpi_deviation_doc;
TRUNCATE TABLE tbl_tpi_observation;
TRUNCATE TABLE tbl_tpi_observation_doc;
TRUNCATE TABLE tbl_tpi_observation_history;
TRUNCATE TABLE tbl_tpi_observation_history_doc;
TRUNCATE TABLE tbl_tts_notification;
TRUNCATE TABLE tbl_tts_notification_recipient;

ALTER TABLE `tbl_tts_task_status_docs`
DROP FOREIGN KEY `tbl_tts_task_status_docs_ibfk_1`

TRUNCATE TABLE tbl_tts_task;
TRUNCATE TABLE tbl_tts_task_status_history;

DELETE FROM tbl_user 
WHERE user_id != 1;

ALTER TABLE tbl_user AUTO_INCREMENT = 2;

TRUNCATE TABLE tbl_user_alert_log;
TRUNCATE TABLE tbl_user_chat;

DELETE FROM tbl_user_district_mapping 
WHERE user_id != 1;

DELETE FROM tbl_user_privilege
WHERE user_id != 1;


DELETE FROM tbl_user_project
WHERE user_id != 1;









