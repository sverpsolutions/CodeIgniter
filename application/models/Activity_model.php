<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_model extends CI_Model {

    protected $table = 'activity_logs';

    public function log($user_id, $action, $module = null, $related_id = null, $description = '') {
        return $this->db->insert($this->table, [
            'user_id'     => $user_id,
            'action'      => $action,
            'module'      => $module,
            'related_id'  => $related_id,
            'description' => $description,
            'ip_address'  => $this->input->ip_address()
        ]);
    }

    public function get_recent($limit = 20) {
        return $this->db->select('activity_logs.*, users.name as user_name')
                        ->join('users', 'users.id = activity_logs.user_id', 'left')
                        ->order_by('activity_logs.created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)->result();
    }

    public function get_by_module($module, $related_id, $limit = 20) {
        return $this->db->select('activity_logs.*, users.name as user_name')
                        ->join('users', 'users.id = activity_logs.user_id', 'left')
                        ->where('module', $module)
                        ->where('related_id', $related_id)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)->result();
    }

    public function get_by_user($user_id, $limit = 20) {
        return $this->db->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)->result();
    }
}
