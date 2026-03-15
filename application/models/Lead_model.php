<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lead_model extends CI_Model {

    protected $table = 'leads';

    public function get($id) {
        return $this->db->select('leads.*, users.name as owner_name')
                        ->join('users', 'users.id = leads.owner_id', 'left')
                        ->where('leads.id', $id)
                        ->get($this->table)->row();
    }

    public function get_all($filters = []) {
        $this->db->select('leads.*, users.name as owner_name')
                 ->join('users', 'users.id = leads.owner_id', 'left');
        
        if (!empty($filters['status'])) $this->db->where('leads.status', $filters['status']);
        if (!empty($filters['source'])) $this->db->where('leads.source', $filters['source']);
        if (!empty($filters['owner_id'])) $this->db->where('leads.owner_id', $filters['owner_id']);
        if (!empty($filters['search'])) {
            $this->db->group_start()
                     ->like('leads.name', $filters['search'])
                     ->or_like('leads.company', $filters['search'])
                     ->or_like('leads.email', $filters['search'])
                     ->group_end();
        }
        
        return $this->db->order_by('leads.created_at', 'DESC')->get($this->table)->result();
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

    public function update_status($id, $status) {
        return $this->db->where('id', $id)->update($this->table, ['status' => $status]);
    }

    public function convert_to_client($lead_id) {
        $lead = $this->get($lead_id);
        if (!$lead) return false;

        $this->load->model('Client_model');
        $client_id = $this->Client_model->create([
            'name'    => $lead->name,
            'company' => $lead->company,
            'phone'   => $lead->phone,
            'email'   => $lead->email,
        ]);

        $this->update($lead_id, [
            'status' => 'won',
            'converted_client_id' => $client_id
        ]);

        return $client_id;
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function count_by_status() {
        return $this->db->select('status, COUNT(*) as count')
                        ->group_by('status')
                        ->get($this->table)->result();
    }

    public function count_by_source() {
        return $this->db->select('source, COUNT(*) as count')
                        ->where('source IS NOT NULL')
                        ->group_by('source')
                        ->get($this->table)->result();
    }

    public function get_recent($limit = 5) {
        return $this->db->select('leads.*, users.name as owner_name')
                        ->join('users', 'users.id = leads.owner_id', 'left')
                        ->order_by('leads.created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)->result();
    }

    public function get_by_status($status) {
        return $this->db->select('leads.*, users.name as owner_name')
                        ->join('users', 'users.id = leads.owner_id', 'left')
                        ->where('leads.status', $status)
                        ->order_by('leads.created_at', 'DESC')
                        ->get($this->table)->result();
    }

    public function search($term) {
        return $this->db->like('name', $term)
                        ->or_like('company', $term)
                        ->or_like('email', $term)
                        ->limit(10)
                        ->get($this->table)->result();
    }
}
