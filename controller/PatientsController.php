<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class Patients { 
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getPatients($search = '', $sort = 'name_asc') {
    // Base query
    $sql = "SELECT DISTINCT ON (p.pat_id)
            p.pat_id, p.pat_fname, p.pat_initial, p.pat_lname, p.pat_dob, p.pat_gender,
            p.pat_phone_number, p.pat_email, p.pat_address, p.pat_occupation,
            a.app_status, a.app_id, a.app_date, a.app_med_status,
            m.med_rec_id, m.med_rec_date
        FROM patient p
        JOIN appointment a ON p.pat_id = a.pat_id
        JOIN medical_record m ON a.app_id = m.app_id
        WHERE a.app_status = 'Completed' AND a.app_med_status = 'Completed'";
    
    // Add search condition if provided
    if (!empty($search)) {
        $sql .= " AND (p.pat_id::text LIKE :search OR 
                      p.pat_fname ILIKE :search OR 
                      p.pat_lname ILIKE :search OR
                      CONCAT(p.pat_fname, ' ', p.pat_lname) ILIKE :search)";
    }
    
    // Add sorting - IMPORTANT: First expression must match DISTINCT ON column
    switch ($sort) {
        case 'id_asc':
            $sql .= " ORDER BY p.pat_id ASC, m.med_rec_date DESC";
            break;
        case 'id_desc':
            $sql .= " ORDER BY p.pat_id DESC, m.med_rec_date DESC";
            break;
        default:
            $sql .= " ORDER BY p.pat_id, p.pat_lname ASC, p.pat_fname ASC, m.med_rec_date DESC";
    }
            
    $stmt = $this->conn->prepare($sql);
    
    if (!empty($search)) {
        $searchParam = "%$search%";
        $stmt->bindParam(':search', $searchParam);
    }
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function getMedicalRecordsByPatientId($pat_id) {
        $sql = "SELECT a.app_id, a.app_date, m.*
                FROM appointment a
                JOIN medical_record m ON a.app_id = m.app_id
                WHERE a.pat_id = :pat_id 
                  AND a.app_status = 'Completed' 
                  AND a.app_med_status = 'Completed'
                ORDER BY a.app_date DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':pat_id', $pat_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMedicalRecordWithRelatedData($pat_id, $app_id) {
        $sql = "SELECT PAT.PAT_ID, PAT.PAT_FNAME, PAT.PAT_LNAME, PAT.PAT_DOB, PAT.PAT_GENDER,
                        PAT.PAT_PHONE_NUMBER, PAT.PAT_EMAIL, PAT.PAT_ADDRESS, PAT.PAT_OCCUPATION,
                        APP.APP_ID, APP.APP_DATE, APP.APP_STATUS, APP.APP_REMARKS, APP.APP_MED_STATUS,
                        MED.MED_REC_ID, MED.MED_REC_VISUAL_NEEDS, MED.MED_REC_CHIEF_COMPLAINT,
                        MED.MED_REC_OCULAR_HISTORY, MED.MED_REC_MEDICAL_HISTORY, MED.MED_REC_FAMILY_HISTORY,
                        MED.MED_REC_OPHITHALMOSCOPY, MED.MED_REC_OLD_REX_OD, MED.MED_REC_OLD_REX_OS,
                        MED.MED_REC_ISHIHARA_TEST_RESULT, MED.MED_REC_DATE, MED.MED_REC_REMARKS,
                        VACC.VACC_FAR_OD, VACC.VACC_FAR_OS, VACC.VACC_FAR_OU,
                        VACC.VACC_NEAR_OD, VACC.VACC_NEAR_OS, VACC.VACC_NEAR_OU,
                        VACC.VACC_PH_OD, VACC.VACC_PH_OS,
                        VASC.VASC_FAR_OD, VASC.VASC_FAR_OS, VASC.VASC_FAR_OU,
                        VASC.VASC_NEAR_OD, VASC.VASC_NEAR_OS, VASC.VASC_NEAR_OU,
                        PD.PD_FAR_OD, PD.PD_FAR_OS, PD.PD_FAR_OU,
                        PD.PD_NEAR_OD, PD.PD_NEAR_OS, PD.PD_NEAR_OU,
                        RFN.RFN_OD_GRADE, RFN.RFN_OS_GRADE, RFN.RFN_ADD, RFN.RFN_VA, RFN.RFN_OD, RFN.RFN_OS,
                        TRIAL.TRIAL_OD_GRADE, TRIAL.TRIAL_OS_GRADE, TRIAL.TRIAL_ADD, TRIAL.TRIAL_VA, TRIAL.TRIAL_OD, TRIAL.TRIAL_OS,  
                        FINAL.FNL_RX_SPHERE_OD, FINAL.FNL_RX_CYLINDER_OD, FINAL.FNL_RX_AXIS_OD, FINAL.FNL_RX_ADD_OD, FINAL.FNL_RX_PRISM_OD, FINAL.FNL_RX_VA_OD,
                        FINAL.FNL_RX_SPHERE_OS, FINAL.FNL_RX_CYLINDER_OS, FINAL.FNL_RX_AXIS_OS, FINAL.FNL_RX_ADD_OS, FINAL.FNL_RX_PRISM_OS, FINAL.FNL_RX_VA_OS,
                        OTHER.OTR_TEST_DIAGNOSIS, OTHER.OTR_TEST_MANAGEMENT_PLAN, OTHER.OTR_TEST_CLINICAL, OTHER.OTR_TEST_RECOMMENDATIONS_LENS, OTHER.OTR_TEST_PAL
           FROM
                PATIENT PAT
            JOIN
                APPOINTMENT APP ON PAT.PAT_ID = APP.PAT_ID
            JOIN
                MEDICAL_RECORD MED ON APP.APP_ID = MED.APP_ID
            LEFT JOIN
                VACC_RESULT VACC ON MED.MED_REC_ID = VACC.MED_REC_ID
            LEFT JOIN
                VASC_RESULT VASC ON MED.MED_REC_ID = VASC.MED_REC_ID
            LEFT JOIN
                PD_RESULT PD ON MED.MED_REC_ID = PD.MED_REC_ID
            LEFT JOIN
                REFRACTION_RESULT RFN ON MED.MED_REC_ID = RFN.MED_REC_ID
            LEFT JOIN
                TRIAL_FRAME_RESULT TRIAL ON MED.MED_REC_ID = TRIAL.MED_REC_ID
            LEFT JOIN
                FINAL_RX FINAL ON MED.MED_REC_ID = FINAL.MED_REC_ID
            LEFT JOIN
                OTHER_TEST OTHER ON MED.MED_REC_ID = FINAL.MED_REC_ID
            WHERE
                MED.pat_id = :pat_id AND MED.app_id = :app_id";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':pat_id', $pat_id, PDO::PARAM_INT);
        $stmt->bindParam(':app_id', $app_id, PDO::PARAM_INT);
        $stmt->execute();
    
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }       
}