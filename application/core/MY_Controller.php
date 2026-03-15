<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller - Base controller for all authenticated controllers
 */
class MY_Controller extends CI_Controller {

    protected $current_user = null;

    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        
        $this->current_user = (object) [
            'id'    => $this->session->userdata('user_id'),
            'name'  => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email'),
            'role'  => $this->session->userdata('user_role'),
        ];

        // Load common models
        $this->load->model('Notification_model');
        
        // Make current_user available in all views
        $this->load->vars(['current_user' => $this->current_user]);
    }

    /**
     * Load a view with the main layout (header + sidebar + footer wrapping)
     */
    protected function render($view, $data = []) {
        $data['current_user'] = $this->current_user;
        $data['notifications'] = $this->Notification_model->get_unread($this->current_user->id);
        $data['notification_count'] = count($data['notifications']);
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Log an activity
     */
    protected function log_activity($action, $module = null, $related_id = null, $description = '') {
        $this->load->model('Activity_model');
        $this->Activity_model->log($this->current_user->id, $action, $module, $related_id, $description);
    }

    /**
     * Check if user has a specific role
     */
    protected function require_role($roles) {
        if (!is_array($roles)) $roles = [$roles];
        if (!in_array($this->current_user->role, $roles)) {
            show_error('You do not have permission to access this page.', 403);
        }
    }
}
