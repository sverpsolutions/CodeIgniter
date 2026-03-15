<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Leads extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Lead_model', 'User_model']);
    }

    public function index() {
        $filters = [];
        if ($this->input->get('status')) $filters['status'] = $this->input->get('status');
        if ($this->input->get('source')) $filters['source'] = $this->input->get('source');
        if ($this->input->get('search')) $filters['search'] = $this->input->get('search');

        $data['title'] = 'Leads';
        $data['leads'] = $this->Lead_model->get_all($filters);
        $data['filters'] = $filters;
        $this->render('leads/index', $data);
    }

    public function pipeline() {
        $data['title'] = 'Lead Pipeline';
        $statuses = ['new','contacted','qualified','proposal_sent','won','lost'];
        $data['pipeline'] = [];
        foreach ($statuses as $s) {
            $data['pipeline'][$s] = $this->Lead_model->get_by_status($s);
        }
        $this->render('leads/pipeline', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'name'     => $this->input->post('name', TRUE),
                'company'  => $this->input->post('company', TRUE),
                'phone'    => $this->input->post('phone', TRUE),
                'email'    => $this->input->post('email', TRUE),
                'source'   => $this->input->post('source', TRUE),
                'industry' => $this->input->post('industry', TRUE),
                'status'   => $this->input->post('status', TRUE) ?: 'new',
                'owner_id' => $this->input->post('owner_id') ?: $this->current_user->id,
                'value'    => $this->input->post('value') ?: 0,
                'notes'    => $this->input->post('notes', TRUE),
            ];
            $id = $this->Lead_model->create($insert);
            $this->log_activity('created', 'lead', $id, 'created lead "' . $insert['name'] . '"');
            $this->session->set_flashdata('success', 'Lead created successfully.');
            redirect('leads');
        }

        $data['title'] = 'Add Lead';
        $data['users'] = $this->User_model->get_all();
        $this->render('leads/form', $data);
    }

    public function edit($id) {
        $data['lead'] = $this->Lead_model->get($id);
        if (!$data['lead']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'name'     => $this->input->post('name', TRUE),
                'company'  => $this->input->post('company', TRUE),
                'phone'    => $this->input->post('phone', TRUE),
                'email'    => $this->input->post('email', TRUE),
                'source'   => $this->input->post('source', TRUE),
                'industry' => $this->input->post('industry', TRUE),
                'status'   => $this->input->post('status', TRUE),
                'owner_id' => $this->input->post('owner_id'),
                'value'    => $this->input->post('value') ?: 0,
                'notes'    => $this->input->post('notes', TRUE),
            ];
            $this->Lead_model->update($id, $update);
            $this->log_activity('updated', 'lead', $id, 'updated lead "' . $update['name'] . '"');
            $this->session->set_flashdata('success', 'Lead updated successfully.');
            redirect('leads');
        }

        $data['title'] = 'Edit Lead';
        $data['users'] = $this->User_model->get_all();
        $this->render('leads/form', $data);
    }

    public function view($id) {
        $data['lead'] = $this->Lead_model->get($id);
        if (!$data['lead']) show_404();
        
        $this->load->model(['Note_model', 'Activity_model']);
        $data['title'] = 'Lead: ' . $data['lead']->name;
        $data['notes'] = $this->Note_model->get_by_relation('lead', $id);
        $data['activities'] = $this->Activity_model->get_by_module('lead', $id);
        $this->render('leads/view', $data);
    }

    public function delete($id) {
        $this->Lead_model->delete($id);
        $this->log_activity('deleted', 'lead', $id, 'deleted a lead');
        $this->session->set_flashdata('success', 'Lead deleted.');
        redirect('leads');
    }

    public function convert($id) {
        $client_id = $this->Lead_model->convert_to_client($id);
        if ($client_id) {
            $this->log_activity('converted', 'lead', $id, 'converted lead to client');
            $this->session->set_flashdata('success', 'Lead converted to client successfully!');
            redirect('clients/view/' . $client_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to convert lead.');
            redirect('leads');
        }
    }

    public function update_status() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $this->Lead_model->update_status($id, $status);
        echo json_encode(['success' => true]);
    }
}
