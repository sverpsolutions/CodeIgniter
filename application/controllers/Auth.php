<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        $this->login();
    }

    public function login() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        if ($this->input->method() === 'post') {
            $email    = $this->input->post('email', TRUE);
            $password = $this->input->post('password');

            $user = $this->User_model->authenticate($email, $password);

            if ($user) {
                $this->session->set_userdata([
                    'user_id'    => $user->id,
                    'user_name'  => $user->name,
                    'user_email' => $user->email,
                    'user_role'  => $user->role,
                    'logged_in'  => TRUE
                ]);
                redirect('dashboard');
            } else {
                $data['error'] = 'Invalid email or password.';
            }
        }

        $data['title'] = 'Login - SVERP CRM';
        $this->load->view('auth/login', $data ?? []);
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    public function setup_db() {
        // One-time database setup controller
        $this->load->dbforge();
        
        // Read and execute the schema SQL
        $schema_path = FCPATH . 'database/schema.sql';
        if (!file_exists($schema_path)) {
            show_error('Schema file not found at: ' . $schema_path);
            return;
        }

        $sql = file_get_contents($schema_path);
        $queries = explode(';', $sql);
        
        $success = 0;
        $errors = [];
        
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query) && strpos($query, '--') !== 0) {
                try {
                    $this->db->query($query);
                    $success++;
                } catch (Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        echo "<h2>Database Setup Complete</h2>";
        echo "<p>Executed {$success} queries successfully.</p>";
        if (!empty($errors)) {
            echo "<h3>Errors:</h3><ul>";
            foreach ($errors as $err) {
                echo "<li>{$err}</li>";
            }
            echo "</ul>";
        }
        echo "<p><a href='" . base_url('auth/login') . "'>Go to Login</a></p>";
        echo "<p><strong>Default Login:</strong> admin@sverp.com / admin123</p>";
    }
}
