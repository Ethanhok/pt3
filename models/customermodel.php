<?php
class CustomerModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // READ ALL
    public function readAll() {
        $sql = "SELECT * FROM tbl_customers_a215521 ORDER BY fld_customer_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CREATE
    public function create($data) {
        $sql = "INSERT INTO tbl_customers_a215521
                (fld_customer_num, fld_customer_name, fld_customer_gender, fld_customer_phone, fld_register_date)
                VALUES (:num, :name, :gender, :phone, :regdate)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":num", $data['fld_customer_num']);
        $stmt->bindParam(":name", $data['fld_customer_name']);
        $stmt->bindParam(":gender", $data['fld_customer_gender']);
        $stmt->bindParam(":phone", $data['fld_customer_phone']);
        $stmt->bindParam(":regdate", $data['fld_register_date']);
        return $stmt->execute();
    }

    // READ ONE (for edit)
    public function readOne($id) {
        $sql = "SELECT * FROM tbl_customers_a215521 WHERE fld_customer_num = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($data) {
        $sql = "UPDATE tbl_customers_a215521
                SET fld_customer_name=:name, fld_customer_gender=:gender, fld_customer_phone=:phone, fld_register_date=:regdate
                WHERE fld_customer_num = :num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":num", $data['fld_customer_num']);
        $stmt->bindParam(":name", $data['fld_customer_name']);
        $stmt->bindParam(":gender", $data['fld_customer_gender']);
        $stmt->bindParam(":phone", $data['fld_customer_phone']);
        $stmt->bindParam(":regdate", $data['fld_register_date']);
        return $stmt->execute();
    }

    // DELETE
    public function delete($id) {
        $sql = "DELETE FROM tbl_customers_a215521 WHERE fld_customer_num = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>
