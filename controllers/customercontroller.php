<?php
class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("customers", ["customers" => $records]);
    }

    public function save() {
        $data = $_POST;
        $this->model->create($data);
        header("Location: " . BASE_URL . "customercontroller");
        exit();
    }

    public function edit($id) {
    
        $single = $this->model->readOne($id);
        $records = $this->model->readAll();
        $this->view("customers", ["customers" => $records, "acustomer" => $single]);
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);
        header("Location: " . BASE_URL . "customercontroller");
        exit();
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: " . BASE_URL . "customercontroller");
        exit();
    }
}
?>
