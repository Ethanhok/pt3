<?php
class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("staffs", ["staffs" => $records]);
    }

    public function save() {
        $data = $_POST;
        $exist = $this->model->readOne($data['fld_staff_num']);
        if ($exist) {
            $this->model->update($data);
        } else {
            $this->model->create($data);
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
        header("Location: " . BASE_URL . "staffcontroller");
        exit();
    }
}
