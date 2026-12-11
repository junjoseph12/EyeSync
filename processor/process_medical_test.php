<?php
session_start(); 
if (!isset($_SESSION['user_id'])) {
    die('User is not logged in.');
}

$user_id = $_SESSION['user_id'];

include('../DBmodel/connection.php');
require_once '../controller/MedicalRecord.php';

$database = new Database();
$medicalRecord = new MedicalRecord();

$conn = $database->connect();

if ($conn === null) {
    die("Connection failed.");
}
    
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    function nullIfEmpty($value) {
        return isset($value) && trim($value) !== '' ? $value : null;
    }

    try {
        // 1. Insert basic medical record data
        $med_rec_id = $medicalRecord->createMedicalRecord([
            'visual_needs' => nullIfEmpty($_POST['visual_needs']),
            'chief_complaint' => nullIfEmpty($_POST['chief_complaint']),
            'ocular_history' => nullIfEmpty($_POST['ocular_history']),
            'medical_history' => nullIfEmpty($_POST['medical_history']),
            'family_history' => nullIfEmpty($_POST['family_history']),
            'ophthalmoscopy' => nullIfEmpty($_POST['ophthalmoscopy']),
            'old_rex_od' => nullIfEmpty($_POST['old_rex_od']),
            'old_rex_os' => nullIfEmpty($_POST['old_rex_os']),
            'ishihara_test_result' => nullIfEmpty($_POST['ishihara_test_result']),
            'remarks' => nullIfEmpty($_POST['remarks']),
            'acc_id' => $user_id,
            'pat_id' => nullIfEmpty($_POST['patient_id']),
            'app_id' => nullIfEmpty($_POST['appointment_id']),
        ]);

        // 2. VACC Test
        $medicalRecord->createVaccResult([
            'far_od' => nullIfEmpty($_POST['vacc_far_od']),
            'far_os' => nullIfEmpty($_POST['vacc_far_os']),
            'far_ou' => nullIfEmpty($_POST['vacc_far_ou']),
            'near_od' => nullIfEmpty($_POST['vacc_near_od']),
            'near_os' => nullIfEmpty($_POST['vacc_near_os']),
            'near_ou' => nullIfEmpty($_POST['vacc_near_ou']),
            'ph_od' => nullIfEmpty($_POST['vacc_ph_od']),
            'ph_os' => nullIfEmpty($_POST['vacc_ph_os']),
            'med_rec_id' => $med_rec_id
        ]);

        // 3. VASC Test
        $medicalRecord->createVascResult([
            'far_od' => nullIfEmpty($_POST['vasc_far_od']),
            'far_os' => nullIfEmpty($_POST['vasc_far_os']),
            'far_ou' => nullIfEmpty($_POST['vasc_far_ou']),
            'near_od' => nullIfEmpty($_POST['vasc_near_od']),
            'near_os' => nullIfEmpty($_POST['vasc_near_os']),
            'near_ou' => nullIfEmpty($_POST['vasc_near_ou']),
            'med_rec_id' => $med_rec_id
        ]);

        // 4. PD Test
        $medicalRecord->createPdResult([
            'far_od' => nullIfEmpty($_POST['pd_far_od']),
            'far_os' => nullIfEmpty($_POST['pd_far_os']),
            'far_ou' => nullIfEmpty($_POST['pd_far_ou']),
            'near_od' => nullIfEmpty($_POST['pd_near_od']),
            'near_os' => nullIfEmpty($_POST['pd_near_os']),
            'near_ou' => nullIfEmpty($_POST['pd_near_ou']),
            'med_rec_id' => $med_rec_id
        ]);

        // 5. Refraction
        $medicalRecord->createRefractionResults([
            'rfn_od_grade' => nullIfEmpty($_POST['rfn_od_grade']),
            'rfn_os_grade' => nullIfEmpty($_POST['rfn_os_grade']),
            'rfn_add' => nullIfEmpty($_POST['rfn_add']),
            'rfn_va' => nullIfEmpty($_POST['rfn_va']),
            'rfn_od' => nullIfEmpty($_POST['rfn_od']),
            'rfn_os' => nullIfEmpty($_POST['rfn_os']),
            'med_rec_id' => $med_rec_id
        ]);

        // 6. Trial Frame
        $medicalRecord->createTrialFrameResults([
            'trial_od_grade' => nullIfEmpty($_POST['trial_od_grade']),
            'trial_os_grade' => nullIfEmpty($_POST['trial_os_grade']),
            'trial_add' => nullIfEmpty($_POST['trial_add']),
            'trial_va' => nullIfEmpty($_POST['trial_va']),
            'trial_od' => nullIfEmpty($_POST['trial_od']),
            'trial_os' => nullIfEmpty($_POST['trial_os']),
            'med_rec_id' => $med_rec_id
        ]);

        // 7. Final RX
        $medicalRecord->createFinalRx([
            'sphere_od' => nullIfEmpty($_POST['fnl_sphere_od']),
            'cylinder_od' => nullIfEmpty($_POST['fnl_cylinder_od']),
            'axis_od' => nullIfEmpty($_POST['fnl_axis_od']),
            'add_od' => nullIfEmpty($_POST['fnl_add_od']),
            'prism_od' => nullIfEmpty($_POST['fnl_prism_od']),
            'va_od' => nullIfEmpty($_POST['fnl_va_od']),
            'sphere_os' => nullIfEmpty($_POST['fnl_sphere_os']),
            'cylinder_os' => nullIfEmpty($_POST['fnl_cylinder_os']),
            'axis_os' => nullIfEmpty($_POST['fnl_axis_os']),
            'add_os' => nullIfEmpty($_POST['fnl_add_os']),
            'prism_os' => nullIfEmpty($_POST['fnl_prism_os']),
            'va_os' => nullIfEmpty($_POST['fnl_va_os']),
            'med_rec_id' => $med_rec_id
        ]);

        $recommendations_data = [];

        // SV
        foreach ($_POST['SvReco'] ?? [] as $reco) {
            $recommendations_data[] = [
                'type' => 'SV',
                'value' => $reco
            ];
        }

        // BV
        foreach ($_POST['BvReco'] ?? [] as $reco) {
            $recommendations_data[] = [
                'type' => 'BV',
                'value' => $reco
            ];
        }

        // 8. Other Tests
        $medicalRecord->createOtherTest([
            'diagnosis' => nullIfEmpty($_POST['otr_test_diagnosis']),
            'management_plan' => nullIfEmpty($_POST['otr_management_plan']),
            'clinical' => nullIfEmpty($_POST['otr_test_clinic']),
            'recommendations_lens' => json_encode($recommendations_data),
            'pal' => nullIfEmpty($_POST['otr_pal']),
            'med_rec_id' => $med_rec_id
        ]);

        $medicalRecord->updateAppointmentStatus( $_POST['appointment_id']);
        
        header('Location: ../view/admin/appointments.php?status=success');
        exit();

    } catch (Exception $e) {
        http_response_code(500);
        header('Location: ../view/admin/appointments.php?status=error&message=' . urlencode($e->getMessage()));
        exit();
    }
}
?>