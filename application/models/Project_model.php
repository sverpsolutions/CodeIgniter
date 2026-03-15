<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model {

    protected $table = 'projects';

    public function get($id) {
        return $this->db->select('projects.*, clients.name as client_name')
                        ->join('clients', 'clients.id = projects.client_id', 'left')
                        ->where('projects.id', $id)
                        ->get($this->table)->row();
    }

    public function get_all($filters = []) {
        $this->db->select('projects.*, clients.name as client_name')
                 ->join('clients', 'clients.id = projects.client_id', 'left');
        
        if (!empty($filters['status'])) $this->db->where('projects.status', $filters['status']);
        if (!empty($filters['client_id'])) $this->db->where('projects.client_id', $filters['client_id']);
        
        return $this->db->order_by('projects.created_at', 'DESC')->get($this->table)->result();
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
        $projects = $this->db->select('id, name')->order_by('name')->get($this->table)->result();
        $dropdown = ['' => '-- Select Project --'];
        foreach ($projects as $p) {
            $dropdown[$p->id] = $p->name;
        }
        return $dropdown;
    }

    public function get_project_tasks($project_id) {
        return $this->db->where('project_id', $project_id)->get('tasks')->result();
    }

    public function search($term) {
        return $this->db->select('projects.*, clients.name as client_name')
                        ->join('clients', 'clients.id = projects.client_id', 'left')
                        ->like('projects.name', $term)
                        ->limit(10)
                        ->get($this->table)->result();
    }
}
