<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Deal_model extends CI_Model {

    protected $table = 'deals';

    public function get($id) {
        return $this->db->select('deals.*, clients.name as client_name, users.name as owner_name')
                        ->join('clients', 'clients.id = deals.client_id', 'left')
                        ->join('users', 'users.id = deals.owner_id', 'left')
                        ->where('deals.id', $id)
                        ->get($this->table)->row();
    }

    public function get_all($filters = []) {
        $this->db->select('deals.*, clients.name as client_name, users.name as owner_name')
                 ->join('clients', 'clients.id = deals.client_id', 'left')
                 ->join('users', 'users.id = deals.owner_id', 'left');
        
        if (!empty($filters['stage'])) $this->db->where('deals.stage', $filters['stage']);
        if (!empty($filters['owner_id'])) $this->db->where('deals.owner_id', $filters['owner_id']);
        
        return $this->db->order_by('deals.created_at', 'DESC')->get($this->table)->result();
    }

    public function get_by_stage($stage) {
        return $this->db->select('deals.*, clients.name as client_name, users.name as owner_name')
                        ->join('clients', 'clients.id = deals.client_id', 'left')
                        ->join('users', 'users.id = deals.owner_id', 'left')
                        ->where('deals.stage', $stage)
                        ->order_by('deals.created_at', 'DESC')
                        ->get($this->table)->result();
    }

    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function update_stage($id, $stage) {
        return $this->db->where('id', $id)->update($this->table, ['stage' => $stage]);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function count_active() {
        return $this->db->where_not_in('stage', ['closed_won', 'closed_lost'])
                        ->count_all_results($this->table);
    }

    public function count_by_stage() {
        return $this->db->select('stage, COUNT(*) as count, SUM(expected_revenue) as total_revenue')
                        ->group_by('stage')
                        ->get($this->table)->result();
    }

    public function total_pipeline_value() {
        $result = $this->db->select('SUM(expected_revenue * probability / 100) as weighted_value')
                           ->where_not_in('stage', ['closed_won', 'closed_lost'])
                           ->get($this->table)->row();
        return $result ? $result->weighted_value : 0;
    }

    public function search($term) {
        return $this->db->select('deals.*, clients.name as client_name')
                        ->join('clients', 'clients.id = deals.client_id', 'left')
                        ->like('deals.title', $term)
                        ->limit(10)
                        ->get($this->table)->result();
    }
}
