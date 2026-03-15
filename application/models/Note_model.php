<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Note_model extends CI_Model {

    protected $table = 'notes';

    public function get($id) {
        return $this->db->select('notes.*, users.name as created_by_name')
                        ->join('users', 'users.id = notes.created_by', 'left')
                        ->where('notes.id', $id)
                        ->get($this->table)->row();
    }

    public function get_by_relation($related_to, $related_id) {
        return $this->db->select('notes.*, users.name as created_by_name')
                        ->join('users', 'users.id = notes.created_by', 'left')
                        ->where('related_to', $related_to)
                        ->where('related_id', $related_id)
                        ->order_by('created_at', 'DESC')
                        ->get($this->table)->result();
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

    public function search($term) {
        return $this->db->select('notes.*, users.name as created_by_name')
                        ->join('users', 'users.id = notes.created_by', 'left')
                        ->like('content', $term)
                        ->limit(10)
                        ->get($this->table)->result();
    }
}
