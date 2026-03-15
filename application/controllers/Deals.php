<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Deals extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Deal_model', 'Client_model', 'User_model']);
    }

    public function index() {
        $data['title'] = 'Sales Pipeline';
        $stages = ['prospect','qualification','proposal','negotiation','closed_won','closed_lost'];
        $data['pipeline'] = [];
        foreach ($stages as $s) {
            $data['pipeline'][$s] = $this->Deal_model->get_by_stage($s);
        }
        $data['total_value'] = $this->Deal_model->total_pipeline_value();
        $this->render('deals/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'title'            => $this->input->post('title', TRUE),
                'client_id'        => $this->input->post('client_id') ?: null,
                'expected_revenue' => $this->input->post('expected_revenue') ?: 0,
                'probability'      => $this->input->post('probability') ?: 0,
                'stage'            => $this->input->post('stage') ?: 'prospect',
                'close_date'       => $this->input->post('close_date') ?: null,
                'owner_id'         => $this->input->post('owner_id') ?: $this->current_user->id,
                'notes'            => $this->input->post('notes', TRUE),
            ];
            $id = $this->Deal_model->create($insert);
            $this->log_activity('created', 'deal', $id, 'created deal "' . $insert['title'] . '"');
            $this->session->set_flashdata('success', 'Deal created successfully.');
            redirect('deals');
        }

        $data['title'] = 'Create Deal';
        $data['clients'] = $this->Client_model->get_dropdown();
        $data['users'] = $this->User_model->get_all();
        $this->render('deals/form', $data);
    }

    public function edit($id) {
        $data['deal'] = $this->Deal_model->get($id);
        if (!$data['deal']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'title'            => $this->input->post('title', TRUE),
                'client_id'        => $this->input->post('client_id') ?: null,
                'expected_revenue' => $this->input->post('expected_revenue') ?: 0,
                'probability'      => $this->input->post('probability') ?: 0,
                'stage'            => $this->input->post('stage'),
                'close_date'       => $this->input->post('close_date') ?: null,
                'owner_id'         => $this->input->post('owner_id'),
                'notes'            => $this->input->post('notes', TRUE),
            ];
            $this->Deal_model->update($id, $update);
            $this->log_activity('updated', 'deal', $id, 'updated deal "' . $update['title'] . '"');
            $this->session->set_flashdata('success', 'Deal updated.');
            redirect('deals');
        }

        $data['title'] = 'Edit Deal';
        $data['clients'] = $this->Client_model->get_dropdown();
        $data['users'] = $this->User_model->get_all();
        $this->render('deals/form', $data);
    }

    public function delete($id) {
        $this->Deal_model->delete($id);
        $this->log_activity('deleted', 'deal', $id, 'deleted a deal');
        $this->session->set_flashdata('success', 'Deal deleted.');
        redirect('deals');
    }

    public function update_stage() {
        $id = $this->input->post('id');
        $stage = $this->input->post('stage');
        $this->Deal_model->update_stage($id, $stage);
        $this->log_activity('updated', 'deal', $id, 'moved deal to stage "' . $stage . '"');
        echo json_encode(['success' => true]);
    }
}
