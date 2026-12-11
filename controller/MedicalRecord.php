<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class MedicalRecord {
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }
    
    // Create a new medical record
    public function createMedicalRecord($data) {
        $query = "INSERT INTO MEDICAL_RECORD (
            MED_REC_VISUAL_NEEDS, MED_REC_CHIEF_COMPLAINT, MED_REC_OCULAR_HISTORY,
            MED_REC_MEDICAL_HISTORY, MED_REC_FAMILY_HISTORY, MED_REC_OPHITHALMOSCOPY,
            MED_REC_OLD_REX_OD, MED_REC_OLD_REX_OS,
            MED_REC_ISHIHARA_TEST_RESULT, MED_REC_DATE, MED_REC_REMARKS,
            ACC_ID, PAT_ID, APP_ID
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_DATE, ?, ?, ?, ?) RETURNING MED_REC_ID";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            $data['visual_needs'], $data['chief_complaint'], $data['ocular_history'],
            $data['medical_history'], $data['family_history'], $data['ophthalmoscopy'],
            $data['old_rex_od'], $data['old_rex_os'],
            $data['ishihara_test_result'], $data['remarks'],
            $data['acc_id'], $data['pat_id'], $data['app_id']
        ]);
        
        return $stmt->fetchColumn();
    }

    // Save VACC test results
    public function createVaccResult($data) {
        $query = "INSERT INTO VACC_RESULT (
            VACC_FAR_OD, VACC_FAR_OS, VACC_FAR_OU,
            VACC_NEAR_OD, VACC_NEAR_OS, VACC_NEAR_OU,
            VACC_PH_OD, VACC_PH_OS, MED_REC_ID
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $this->db->prepare($query)->execute([
            $data['far_od'], $data['far_os'], $data['far_ou'],
            $data['near_od'], $data['near_os'], $data['near_ou'],
            $data['ph_od'], $data['ph_os'], $data['med_rec_id']
        ]);
    }

    // Save VASC test results
    public function createVascResult($data) {
        $query = "INSERT INTO VASC_RESULT (
            VASC_FAR_OD, VASC_FAR_OS, VASC_FAR_OU,
            VASC_NEAR_OD, VASC_NEAR_OS, VASC_NEAR_OU,
            MED_REC_ID
        ) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $this->db->prepare($query)->execute([
            $data['far_od'], $data['far_os'], $data['far_ou'],
            $data['near_od'], $data['near_os'], $data['near_ou'],
            $data['med_rec_id']
        ]);
    }

    // Save PD test results
    public function createPdResult($data) {
        $query = "INSERT INTO PD_RESULT (
            PD_FAR_OD, PD_FAR_OS, PD_FAR_OU,
            PD_NEAR_OD, PD_NEAR_OS, PD_NEAR_OU, MED_REC_ID
        ) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $this->db->prepare($query)->execute([
            $data['far_od'], $data['far_os'], $data['far_ou'],
            $data['near_od'], $data['near_os'], $data['near_ou'], $data['med_rec_id']
        ]);
    }

    // Save Refraction results
    public function createRefractionResults($data) {
        $query = "INSERT INTO REFRACTION_RESULT (
            RFN_OD_GRADE, RFN_OS_GRADE, RFN_ADD, RFN_VA, RFN_OD, RFN_OS, MED_REC_ID
        ) VALUES (?, ?, ?, ?, ?, ?, ?)";

        $this->db->prepare($query)->execute([
            $data['rfn_od_grade'], $data['rfn_os_grade'], $data['rfn_add'],
            $data['rfn_va'], $data['rfn_od'], $data['rfn_os'], $data['med_rec_id']
        ]);
    }

    // Save Trial Frame results
    public function createTrialFrameResults($data) {
        $query = "INSERT INTO TRIAL_FRAME_RESULT (
            TRIAL_OD_GRADE, TRIAL_OS_GRADE, TRIAL_ADD, TRIAL_VA, TRIAL_OD, TRIAL_OS, MED_REC_ID
        ) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $this->db->prepare($query)->execute([
            $data['trial_od_grade'], $data['trial_os_grade'], $data['trial_add'],
            $data['trial_va'], $data['trial_od'], $data['trial_os'], $data['med_rec_id']
        ]);
    }

    // Save Final RX results
    public function createFinalRx($data) {
        $query = "INSERT INTO FINAL_RX (
            FNL_RX_SPHERE_OD, FNL_RX_CYLINDER_OD, FNL_RX_AXIS_OD, FNL_RX_ADD_OD, FNL_RX_PRISM_OD, FNL_RX_VA_OD,
            FNL_RX_SPHERE_OS, FNL_RX_CYLINDER_OS, FNL_RX_AXIS_OS, FNL_RX_ADD_OS, FNL_RX_PRISM_OS, FNL_RX_VA_OS,
            MED_REC_ID
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $this->db->prepare($query)->execute([
            $data['sphere_od'], $data['cylinder_od'], $data['axis_od'], $data['add_od'], $data['prism_od'], $data['va_od'],
            $data['sphere_os'], $data['cylinder_os'], $data['axis_os'], $data['add_os'], $data['prism_os'], $data['va_os'],
            $data['med_rec_id']
        ]);
    }

    // Save Other Test results
    public function createOtherTest($data) {
        $query = "INSERT INTO OTHER_TEST (
            OTR_TEST_DIAGNOSIS, OTR_TEST_MANAGEMENT_PLAN, OTR_TEST_CLINICAL,
            OTR_TEST_RECOMMENDATIONS_LENS, OTR_TEST_PAL, MED_REC_ID
        ) VALUES (?, ?, ?, ?, ?, ?)";
        
        $this->db->prepare($query)->execute([
            $data['diagnosis'], $data['management_plan'], $data['clinical'],
            $data['recommendations_lens'], $data['pal'], $data['med_rec_id']
        ]);
    }

    // Update App Medical Status
    public function updateAppointmentStatus($app_id) {
        $query = "UPDATE APPOINTMENT SET APP_MED_STATUS = 'Completed' WHERE APP_ID = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$app_id]);
    }

}