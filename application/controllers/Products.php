<?php

class Products extends CI_Controller {

    public function index() {
        $this->load->model('Product_model');

        $data['products'] = $this->Product_model->get_all_products();

        $this->load->view('products_list', $data);
    }

    public function create() {
        $this->load->view('add_product');
    }

    public function store() {
        $this->load->model('Product_model');

        $data = [
            'name' => $this->input->post('name'),
            'price' => $this->input->post('price'),
            'description' => $this->input->post('description'),
            'stock' => $this->input->post('stock'),
        ];

        $this->Product_model->insert_product($data);

        redirect('products');
    }
}

