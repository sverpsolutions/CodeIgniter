<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Password_model extends CI_Model {

    protected $table = 'password_vault';

    public function get($id, $user_id) {
        return $this->db->where('id', $id)->where('user_id', $user_id)->get($this->table)->row();
    }

    public function get_all($user_id, $category = null) {
        $this->db->where('user_id', $user_id);
        if ($category) $this->db->where('category', $category);
        return $this->db->order_by('title', 'ASC')->get($this->table)->result();
    }

    public function create($data) {
        $data['encrypted_password'] = $this->encrypt_password($data['encrypted_password']);
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        if (isset($data['encrypted_password']) && !empty($data['encrypted_password'])) {
            $data['encrypted_password'] = $this->encrypt_password($data['encrypted_password']);
        } else {
            unset($data['encrypted_password']);
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id, $user_id) {
        return $this->db->where('id', $id)->where('user_id', $user_id)->delete($this->table);
    }

    public function get_categories($user_id) {
        return $this->db->select('category, COUNT(*) as count')
                        ->where('user_id', $user_id)
                        ->group_by('category')
                        ->get($this->table)->result();
    }

    private function encrypt_password($password) {
        return $this->encryption->encrypt($password);
    }

    public function decrypt_password($encrypted) {
        return $this->encryption->decrypt($encrypted);
    }
}
