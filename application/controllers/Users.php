<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_role(['admin']);
        $this->load->model('User_model');
    }

    public function index() {
        $data['title'] = 'User Management';
        $data['users'] = $this->User_model->get_all();
        $this->render('users/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'name'     => $this->input->post('name', TRUE),
                'email'    => $this->input->post('email', TRUE),
                'password' => $this->input->post('password'),
                'phone'    => $this->input->post('phone', TRUE),
                'role'     => $this->input->post('role') ?: 'staff',
            ];
            $this->User_model->create($insert);
            $this->session->set_flashdata('success', 'User created.');
            redirect('users');
        }
        $data['title'] = 'Add User';
        $this->render('users/form', $data);
    }

    public function edit($id) {
        $data['user'] = $this->User_model->get($id);
        if (!$data['user']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'name'     => $this->input->post('name', TRUE),
                'email'    => $this->input->post('email', TRUE),
                'password' => $this->input->post('password'),
                'phone'    => $this->input->post('phone', TRUE),
                'role'     => $this->input->post('role'),
                'is_active'=> $this->input->post('is_active') ? 1 : 0,
            ];
            $this->User_model->update($id, $update);
            $this->session->set_flashdata('success', 'User updated.');
            redirect('users');
        }
        $data['title'] = 'Edit User';
        $this->render('users/form', $data);
    }

    public function delete($id) {
        if ($id == $this->current_user->id) {
            $this->session->set_flashdata('error', 'Cannot delete yourself.');
            redirect('users');
        }
        $this->User_model->delete($id);
        $this->session->set_flashdata('success', 'User deleted.');
        redirect('users');
    }
}
