<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model {

    protected $table = 'notifications';

    public function get_unread($user_id, $limit = 10) {
        return $this->db->where('user_id', $user_id)
                        ->where('is_read', 0)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)->result();
    }

    public function get_all($user_id, $limit = 50) {
        return $this->db->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)->result();
    }

    public function create($user_id, $title, $message = '', $type = 'info', $link = '') {
        return $this->db->insert($this->table, [
            'user_id' => $user_id,
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'link'    => $link
        ]);
    }

    public function mark_read($id) {
        return $this->db->where('id', $id)->update($this->table, ['is_read' => 1]);
    }

    public function mark_all_read($user_id) {
        return $this->db->where('user_id', $user_id)->update($this->table, ['is_read' => 1]);
    }

    public function count_unread($user_id) {
        return $this->db->where('user_id', $user_id)->where('is_read', 0)->count_all_results($this->table);
    }
}
