<?php
require_once __DIR__ . '/../DBmodel/connection.php';

class Appointment { 
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function hasExistingAppointmentByName($firstName, $middleInitial, $lastName, $dob) {
        $sql = "SELECT COUNT(*) 
                FROM patient p
                JOIN appointment a ON p.pat_id = a.pat_id
                WHERE p.pat_fname = :firstName 
                AND p.pat_initial = :middleInitial 
                AND p.pat_lname = :lastName
                AND p.pat_dob = :dob
                AND a.app_status IN ('Pending', 'Approved')";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':firstName' => $firstName,
            ':middleInitial' => $middleInitial,
            ':lastName' => $lastName,
            ':dob' => $dob
        ]);
        
        return $stmt->fetchColumn() > 0;
    }

    public function addAppointment($pat_id, $app_date_time, $remarks = 'Eye Exam') {
        $sql = "INSERT INTO appointment (app_date, app_date_time, app_status, app_remarks, app_med_status, pat_id) 
                VALUES (CURRENT_DATE, :app_date_time, 'Pending', :remarks, 'Pending', :pat_id)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':app_date_time' => $app_date_time,
            ':remarks' => $remarks,
            ':pat_id' => $pat_id
        ]);
    }

    public function addPatient($data) {
        $sql = "INSERT INTO patient (pat_fname, pat_initial, pat_lname, pat_dob, pat_gender, pat_phone_number, pat_occupation, pat_email, pat_address)
                VALUES (:first_name, :middle_initial, :last_name, :dob, :gender, :contact, :occupation, :email,  :address)
                RETURNING pat_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':middle_initial' => $data['middle_initial'],
            ':gender' => $data['gender'],
            ':contact' => $data['contact_number'],
            ':email' => $data['email'],
            ':dob' => $data['dob'],
            ':address' => $data['home_address'],
            ':occupation' => $data['occupation'],
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC)['pat_id'];
    }

    public function getApprovals() {
        $sql = "SELECT DISTINCT p.*, a.app_status, a.app_id, a.app_date, a.app_date_time, a.app_med_status
                FROM patient p 
                JOIN appointment a ON p.pat_id = a.pat_id 
                WHERE a.app_status = 'Pending'
                ORDER BY p.pat_id ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

     public function getAppointments($search = '', $sort = 'date_desc') {
        $sql = "SELECT DISTINCT p.*, a.app_status, a.app_id, a.app_date, a.app_date_time, a.app_med_status
                FROM patient p 
                JOIN appointment a ON p.pat_id = a.pat_id 
                WHERE a.app_status = 'Approved' AND a.app_med_status = 'Pending'";
        
        if (!empty($search)) {
            $sql .= " AND (
                CAST(a.app_id AS TEXT) LIKE :search OR 
                LOWER(p.pat_fname) LIKE LOWER(:search) OR 
                LOWER(p.pat_lname) LIKE LOWER(:search) OR 
                p.pat_phone_number LIKE :search OR 
                LOWER(p.pat_email) LIKE LOWER(:search)
            )";
        }
        
        switch ($sort) {
            case 'name_asc':
                $sql .= " ORDER BY p.pat_fname ASC, p.pat_lname ASC";
                break;
            case 'name_desc':
                $sql .= " ORDER BY p.pat_fname DESC, p.pat_lname DESC";
                break;
            case 'id_asc':
                $sql .= " ORDER BY a.app_id ASC";
                break;
            case 'id_desc':
                $sql .= " ORDER BY a.app_id DESC";
                break;
            case 'date_asc':
                $sql .= " ORDER BY a.app_date ASC, a.app_date_time ASC";
                break;
            case 'date_desc':
                $sql .= " ORDER BY a.app_date DESC, a.app_date_time DESC";
                break;
            default:
                $sql .= " ORDER BY a.app_date DESC, a.app_date_time DESC";
        }

        $stmt = $this->conn->prepare($sql);
        
        if (!empty($search)) {
            $searchParam = "%$search%";
            $stmt->bindParam(':search', $searchParam);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateAppointmentStatus($appointmentId, $status) {
        $sql = "UPDATE appointment SET app_status = :status WHERE app_id = :appointmentId";
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':appointmentId', $appointmentId, PDO::PARAM_INT);
        
        if (!$stmt->execute()) {
            error_log("Error updating appointment status: " . implode(" ", $stmt->errorInfo()));
            return false;
        }
        
        return $stmt->rowCount() > 0;
    }

    // Get Final Rx record by appointment ID
    public function getReadyToPayAppointments() {
        $sql = "SELECT DISTINCT p.*, a.app_status, a.app_id, a.app_date, a.app_date_time, a.app_med_status, m.*, f.*,
                                m.med_rec_id,
                                o.otr_test_recommendations_lens
                FROM patient p
                JOIN appointment a ON p.pat_id = a.pat_id
                JOIN medical_record m ON a.app_id = m.app_id
                JOIN other_test o ON m.med_rec_id = o.med_rec_id
                JOIN final_rx f ON m.med_rec_id = f.med_rec_id
                WHERE a.app_status = 'Approved' AND a.app_med_status = 'Completed'
                ORDER BY p.pat_id ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updatePatientAndAddAppointment($pat_id, $pat_phone, $pat_email, $pat_address, $pat_occupation) {
        try {
            $this->conn->beginTransaction();
    
            // 1. Update patient info
            $updateQuery = "UPDATE patient SET pat_phone_number = :phone, pat_email = :email, pat_address = :address, pat_occupation = :occupation WHERE pat_id = :pat_id";
            $stmt1 = $this->conn->prepare($updateQuery);
            $stmt1->execute([
                ':phone' => $pat_phone,
                ':email' => $pat_email,
                ':address' => $pat_address,
                ':occupation' => $pat_occupation,
                ':pat_id' => $pat_id
            ]);
    
            // 2. Insert appointment
            $app_datetime = date('Y-m-d H:i:s');
            $insertQuery = "INSERT INTO appointment (app_date, app_date_time, app_status, app_remarks, app_med_status, pat_id) 
                                   VALUES ( CURRENT_DATE, :app_datetime, 'Approved', 'Eye Exam', 'Pending', :pat_id)
            ";
            $stmt2 = $this->conn->prepare($insertQuery);
            $stmt2->execute([
                ':app_datetime' => $app_datetime,
                ':pat_id' => $pat_id
            ]);
    
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log("Transaction error: " . $e->getMessage());
            return false;
        }
    }
    
}
?>