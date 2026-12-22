<?php
class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("staffs", ["staffs" => $records, "flash" => $flash]);
    }

    public function save() {
        $data = $_POST;
        $exist = $this->model->readOne($data['fld_staff_num']);
        if ($exist) {
            $this->model->update($data);
            $this->flash('Staff updated successfully.', 'success');
        } else {
            $this->model->create($data);
            $this->flash('Staff created successfully.', 'success');
        }
        header("Location: " . BASE_URL . "staffcontroller");
        exit();
    }

    public function edit($id) {
        $single = $this->model->readOne($id);
        $records = $this->model->readAll();
        $this->view("staffs", [
            "staffs" => $records,
            "staff" => $single
        ]);
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');
        header("Location: " . BASE_URL . "staffcontroller");
        exit();
    }
}
