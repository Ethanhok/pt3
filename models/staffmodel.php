<?php
class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_staffs_a215521 ORDER BY fld_staff_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne($id) {
        $sql = "SELECT * FROM tbl_staffs_a215521 WHERE fld_staff_num = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a215521
        (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email)
        VALUES (:num, :name, :phone, :email)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":num", $data['fld_staff_num']);
        $stmt->bindParam(":name", $data['fld_staff_name']);
        $stmt->bindParam(":phone", $data['fld_staff_phone']);
        $stmt->bindParam(":email", $data['fld_staff_email']);
        $stmt->execute();
    }

    public function update($data) {
        $sql = "UPDATE tbl_staffs_a215521
        SET fld_staff_name = :name,
            fld_staff_phone = :phone,
            fld_staff_email = :email
        WHERE fld_staff_num = :num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":num", $data['fld_staff_num']);
        $stmt->bindParam(":name", $data['fld_staff_name']);
        $stmt->bindParam(":phone", $data['fld_staff_phone']);
        $stmt->bindParam(":email", $data['fld_staff_email']);
        $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a215521 WHERE fld_staff_num = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }
}
