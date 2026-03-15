<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Task_model', 'Project_model', 'User_model']);
    }

    public function index() {
        $filters = [];
        if ($this->input->get('status')) $filters['status'] = $this->input->get('status');
        if ($this->input->get('priority')) $filters['priority'] = $this->input->get('priority');
        if ($this->input->get('project_id')) $filters['project_id'] = $this->input->get('project_id');

        $data['title'] = 'Tasks';
        $data['tasks'] = $this->Task_model->get_all($filters);
        $this->render('tasks/index', $data);
    }

    public function board() {
        $data['title'] = 'Task Board';
        $statuses = ['todo', 'in_progress', 'review', 'done'];
        $data['board'] = [];
        foreach ($statuses as $s) {
            $data['board'][$s] = $this->Task_model->get_by_status($s);
        }
        $this->render('tasks/board', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'title'       => $this->input->post('title', TRUE),
                'description' => $this->input->post('description', TRUE),
                'project_id'  => $this->input->post('project_id') ?: null,
                'client_id'   => $this->input->post('client_id') ?: null,
                'assigned_to' => $this->input->post('assigned_to') ?: null,
                'priority'    => $this->input->post('priority') ?: 'medium',
                'status'      => 'todo',
                'due_date'    => $this->input->post('due_date') ?: null,
                'created_by'  => $this->current_user->id,
            ];
            $id = $this->Task_model->create($insert);
            $this->log_activity('created', 'task', $id, 'created task "' . $insert['title'] . '"');
            $this->session->set_flashdata('success', 'Task created successfully.');
            redirect('tasks');
        }

        $data['title'] = 'Create Task';
        $data['projects'] = $this->Project_model->get_dropdown();
        $data['users'] = $this->User_model->get_all();
        $this->render('tasks/form', $data);
    }

    public function edit($id) {
        $data['task'] = $this->Task_model->get($id);
        if (!$data['task']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'title'       => $this->input->post('title', TRUE),
                'description' => $this->input->post('description', TRUE),
                'project_id'  => $this->input->post('project_id') ?: null,
                'client_id'   => $this->input->post('client_id') ?: null,
                'assigned_to' => $this->input->post('assigned_to') ?: null,
                'priority'    => $this->input->post('priority'),
                'status'      => $this->input->post('status'),
                'due_date'    => $this->input->post('due_date') ?: null,
            ];
            $this->Task_model->update($id, $update);
            $this->log_activity('updated', 'task', $id, 'updated task "' . $update['title'] . '"');
            $this->session->set_flashdata('success', 'Task updated.');
            redirect('tasks');
        }

        $data['title'] = 'Edit Task';
        $data['projects'] = $this->Project_model->get_dropdown();
        $data['users'] = $this->User_model->get_all();
        $this->render('tasks/form', $data);
    }

    public function delete($id) {
        $this->Task_model->delete($id);
        $this->log_activity('deleted', 'task', $id, 'deleted a task');
        $this->session->set_flashdata('success', 'Task deleted.');
        redirect('tasks');
    }

    public function update_status() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $this->Task_model->update($id, ['status' => $status]);
        echo json_encode(['success' => true]);
    }
}
