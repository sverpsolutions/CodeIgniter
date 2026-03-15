<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Passwords extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Password_model');
    }

    public function index() {
        $category = $this->input->get('category');
        $data['title'] = 'Password Vault';
        $data['passwords'] = $this->Password_model->get_all($this->current_user->id, $category);
        $data['categories'] = $this->Password_model->get_categories($this->current_user->id);
        $data['current_category'] = $category;
        $this->render('passwords/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'user_id'            => $this->current_user->id,
                'title'              => $this->input->post('title', TRUE),
                'url'                => $this->input->post('url', TRUE),
                'username'           => $this->input->post('username', TRUE),
                'encrypted_password' => $this->input->post('password'),
                'category'           => $this->input->post('category', TRUE) ?: 'general',
                'notes'              => $this->input->post('notes', TRUE),
            ];
            $this->Password_model->create($insert);
            $this->session->set_flashdata('success', 'Password saved securely.');
            redirect('passwords');
        }
        $data['title'] = 'Add Password';
        $this->render('passwords/form', $data);
    }

    public function edit($id) {
        $data['entry'] = $this->Password_model->get($id, $this->current_user->id);
        if (!$data['entry']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'title'              => $this->input->post('title', TRUE),
                'url'                => $this->input->post('url', TRUE),
                'username'           => $this->input->post('username', TRUE),
                'encrypted_password' => $this->input->post('password'),
                'category'           => $this->input->post('category', TRUE) ?: 'general',
                'notes'              => $this->input->post('notes', TRUE),
            ];
            $this->Password_model->update($id, $update);
            $this->session->set_flashdata('success', 'Password updated.');
            redirect('passwords');
        }
        $data['title'] = 'Edit Password';
        $this->render('passwords/form', $data);
    }

    public function delete($id) {
        $this->Password_model->delete($id, $this->current_user->id);
        $this->session->set_flashdata('success', 'Password deleted.');
        redirect('passwords');
    }

    public function decrypt($id) {
        $entry = $this->Password_model->get($id, $this->current_user->id);
        if (!$entry) { echo json_encode(['error' => 'Not found']); return; }
        $plain = $this->Password_model->decrypt_password($entry->encrypted_password);
        echo json_encode(['password' => $plain]);
    }
}
