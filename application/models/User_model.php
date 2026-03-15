<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';


    public function authenticate($email, $password) {
        $user = $this->db->where('email', $email)
                         ->where('is_active', 1)
                         ->get($this->table)
                         ->row();

        if ($user && password_verify($password, $user->password)) {
            // Update last login
            $this->db->where('id', $user->id)->update($this->table, [
                'last_login' => date('Y-m-d H:i:s')
            ]);
            return $user;
        }
        return false;
    }

    public function get($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function get_all() {
        return $this->db->order_by('name', 'ASC')->get($this->table)->result();
    }

    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function get_by_role($role) {
        return $this->db->where('role', $role)->get($this->table)->result();
    }
}
