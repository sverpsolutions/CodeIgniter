<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clients extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Client_model');
    }

    public function index() {
        $filters = [];
        if ($this->input->get('search')) $filters['search'] = $this->input->get('search');

        $data['title'] = 'Clients';
        $data['clients'] = $this->Client_model->get_all($filters);
        $this->render('clients/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'name'       => $this->input->post('name', TRUE),
                'company'    => $this->input->post('company', TRUE),
                'phone'      => $this->input->post('phone', TRUE),
                'email'      => $this->input->post('email', TRUE),
                'address'    => $this->input->post('address', TRUE),
                'city'       => $this->input->post('city', TRUE),
                'state'      => $this->input->post('state', TRUE),
                'country'    => $this->input->post('country', TRUE),
                'zip'        => $this->input->post('zip', TRUE),
                'tax_id'     => $this->input->post('tax_id', TRUE),
                'website'    => $this->input->post('website', TRUE),
                'tags'       => $this->input->post('tags', TRUE),
                'created_by' => $this->current_user->id,
            ];
            $id = $this->Client_model->create($insert);
            $this->log_activity('created', 'client', $id, 'created client "' . $insert['name'] . '"');
            $this->session->set_flashdata('success', 'Client created successfully.');
            redirect('clients');
        }

        $data['title'] = 'Add Client';
        $this->render('clients/form', $data);
    }

    public function edit($id) {
        $data['client'] = $this->Client_model->get($id);
        if (!$data['client']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'name'    => $this->input->post('name', TRUE),
                'company' => $this->input->post('company', TRUE),
                'phone'   => $this->input->post('phone', TRUE),
                'email'   => $this->input->post('email', TRUE),
                'address' => $this->input->post('address', TRUE),
                'city'    => $this->input->post('city', TRUE),
                'state'   => $this->input->post('state', TRUE),
                'country' => $this->input->post('country', TRUE),
                'zip'     => $this->input->post('zip', TRUE),
                'tax_id'  => $this->input->post('tax_id', TRUE),
                'website' => $this->input->post('website', TRUE),
                'tags'    => $this->input->post('tags', TRUE),
            ];
            $this->Client_model->update($id, $update);
            $this->log_activity('updated', 'client', $id, 'updated client "' . $update['name'] . '"');
            $this->session->set_flashdata('success', 'Client updated successfully.');
            redirect('clients');
        }

        $data['title'] = 'Edit Client';
        $this->render('clients/form', $data);
    }

    public function view($id) {
        $data['client'] = $this->Client_model->get($id);
        if (!$data['client']) show_404();

        $data['title'] = 'Client: ' . $data['client']->name;
        $data['projects'] = $this->Client_model->get_client_projects($id);
        $data['invoices'] = $this->Client_model->get_client_invoices($id);
        
        $this->load->model(['Note_model', 'Activity_model']);
        $data['notes'] = $this->Note_model->get_by_relation('client', $id);
        $data['activities'] = $this->Activity_model->get_by_module('client', $id);
        
        $this->render('clients/view', $data);
    }

    public function delete($id) {
        $this->require_role(['admin','manager']);
        $this->Client_model->delete($id);
        $this->log_activity('deleted', 'client', $id, 'deleted a client');
        $this->session->set_flashdata('success', 'Client deleted.');
        redirect('clients');
    }
}
