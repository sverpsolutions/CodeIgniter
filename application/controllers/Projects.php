<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Project_model', 'Client_model', 'Task_model']);
    }

    public function index() {
        $filters = [];
        if ($this->input->get('status')) $filters['status'] = $this->input->get('status');
        if ($this->input->get('client_id')) $filters['client_id'] = $this->input->get('client_id');

        $data['title'] = 'Projects';
        $data['projects'] = $this->Project_model->get_all($filters);
        $this->render('projects/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'name'        => $this->input->post('name', TRUE),
                'client_id'   => $this->input->post('client_id') ?: null,
                'budget'      => $this->input->post('budget') ?: 0,
                'start_date'  => $this->input->post('start_date') ?: null,
                'end_date'    => $this->input->post('end_date') ?: null,
                'status'      => $this->input->post('status') ?: 'not_started',
                'description' => $this->input->post('description', TRUE),
                'created_by'  => $this->current_user->id,
            ];
            $id = $this->Project_model->create($insert);
            $this->log_activity('created', 'project', $id, 'created project "' . $insert['name'] . '"');
            $this->session->set_flashdata('success', 'Project created successfully.');
            redirect('projects');
        }

        $data['title'] = 'Create Project';
        $data['clients'] = $this->Client_model->get_dropdown();
        $this->render('projects/form', $data);
    }

    public function edit($id) {
        $data['project'] = $this->Project_model->get($id);
        if (!$data['project']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'name'        => $this->input->post('name', TRUE),
                'client_id'   => $this->input->post('client_id') ?: null,
                'budget'      => $this->input->post('budget') ?: 0,
                'start_date'  => $this->input->post('start_date') ?: null,
                'end_date'    => $this->input->post('end_date') ?: null,
                'status'      => $this->input->post('status'),
                'progress'    => $this->input->post('progress') ?: 0,
                'description' => $this->input->post('description', TRUE),
            ];
            $this->Project_model->update($id, $update);
            $this->log_activity('updated', 'project', $id, 'updated project "' . $update['name'] . '"');
            $this->session->set_flashdata('success', 'Project updated.');
            redirect('projects');
        }

        $data['title'] = 'Edit Project';
        $data['clients'] = $this->Client_model->get_dropdown();
        $this->render('projects/form', $data);
    }

    public function view($id) {
        $data['project'] = $this->Project_model->get($id);
        if (!$data['project']) show_404();
        
        $data['title'] = 'Project: ' . $data['project']->name;
        $data['tasks'] = $this->Task_model->get_all(['project_id' => $id]);
        
        $this->load->model(['Note_model', 'Activity_model']);
        $data['notes'] = $this->Note_model->get_by_relation('project', $id);
        $data['activities'] = $this->Activity_model->get_by_module('project', $id);
        
        $this->render('projects/view', $data);
    }

    public function delete($id) {
        $this->require_role(['admin','manager']);
        $this->Project_model->delete($id);
        $this->log_activity('deleted', 'project', $id, 'deleted a project');
        $this->session->set_flashdata('success', 'Project deleted.');
        redirect('projects');
    }
}
