<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Client_model extends CI_Model {

    protected $table = 'clients';

    public function get($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function get_all($filters = []) {
        if (!empty($filters['search'])) {
            $this->db->group_start()
                     ->like('name', $filters['search'])
                     ->or_like('company', $filters['search'])
                     ->or_like('email', $filters['search'])
                     ->group_end();
        }
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }

    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function get_dropdown() {
        $clients = $this->db->select('id, name, company')->order_by('name')->get($this->table)->result();
        $dropdown = ['' => '-- Select Client --'];
        foreach ($clients as $c) {
            $dropdown[$c->id] = $c->name . ($c->company ? " ({$c->company})" : '');
        }
        return $dropdown;
    }

    public function get_client_projects($client_id) {
        return $this->db->where('client_id', $client_id)->get('projects')->result();
    }

    public function get_client_invoices($client_id) {
        return $this->db->where('client_id', $client_id)->order_by('created_at', 'DESC')->get('invoices')->result();
    }

    public function get_client_notes($client_id) {
        $this->load->model('Note_model');
        return $this->Note_model->get_by_relation('client', $client_id);
    }

    public function search($term) {
        return $this->db->like('name', $term)
                        ->or_like('company', $term)
                        ->or_like('email', $term)
                        ->limit(10)
                        ->get($this->table)->result();
    }
}
