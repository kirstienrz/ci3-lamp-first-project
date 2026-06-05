<?php

class Product_model extends CI_Model {

    public function get_all_products() {
        return $this->db->get('products')->result();
    }

    public function insert_product($data) {
        return $this->db->insert('products', $data);
    }
}