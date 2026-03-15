<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

    protected $table = 'tasks';

    public function get($id) {
        return $this->db->select('tasks.*, projects.name as project_name, clients.name as client_name, u1.name as assigned_name, u2.name as created_by_name')
                        ->join('projects', 'projects.id = tasks.project_id', 'left')
                        ->join('clients', 'clients.id = tasks.client_id', 'left')
                        ->join('users u1', 'u1.id = tasks.assigned_to', 'left')
                        ->join('users u2', 'u2.id = tasks.created_by', 'left')
                        ->where('tasks.id', $id)
                        ->get($this->table)->row();
    }

    public function get_all($filters = []) {
        $this->db->select('tasks.*, projects.name as project_name, u1.name as assigned_name')
                 ->join('projects', 'projects.id = tasks.project_id', 'left')
                 ->join('users u1', 'u1.id = tasks.assigned_to', 'left');
        
        if (!empty($filters['status'])) $this->db->where('tasks.status', $filters['status']);
        if (!empty($filters['priority'])) $this->db->where('tasks.priority', $filters['priority']);
        if (!empty($filters['project_id'])) $this->db->where('tasks.project_id', $filters['project_id']);
        if (!empty($filters['assigned_to'])) $this->db->where('tasks.assigned_to', $filters['assigned_to']);
        
        return $this->db->order_by('tasks.due_date', 'ASC')->get($this->table)->result();
    }

    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        if (isset($data['status']) && $data['status'] === 'done') {
            $data['completed_at'] = date('Y-m-d H:i:s');
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function count_pending() {
        return $this->db->where_in('status', ['todo', 'in_progress'])
                        ->count_all_results($this->table);
    }

    public function get_upcoming($limit = 5) {
        return $this->db->select('tasks.*, projects.name as project_name, u1.name as assigned_name')
                        ->join('projects', 'projects.id = tasks.project_id', 'left')
                        ->join('users u1', 'u1.id = tasks.assigned_to', 'left')
                        ->where('tasks.status !=', 'done')
                        ->where('tasks.due_date >=', date('Y-m-d'))
                        ->order_by('tasks.due_date', 'ASC')
                        ->limit($limit)
                        ->get($this->table)->result();
    }

    public function get_by_status($status) {
        return $this->db->select('tasks.*, projects.name as project_name, u1.name as assigned_name')
                        ->join('projects', 'projects.id = tasks.project_id', 'left')
                        ->join('users u1', 'u1.id = tasks.assigned_to', 'left')
                        ->where('tasks.status', $status)
                        ->order_by('tasks.due_date', 'ASC')
                        ->get($this->table)->result();
    }
}
