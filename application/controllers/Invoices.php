<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoices extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Invoice_model', 'Client_model', 'Project_model']);
    }

    public function index() {
        $filters = [];
        if ($this->input->get('status')) $filters['status'] = $this->input->get('status');
        if ($this->input->get('client_id')) $filters['client_id'] = $this->input->get('client_id');

        $data['title'] = 'Invoices';
        $data['invoices'] = $this->Invoice_model->get_all($filters);
        $this->render('invoices/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            $insert = [
                'client_id'   => $this->input->post('client_id') ?: null,
                'project_id'  => $this->input->post('project_id') ?: null,
                'issue_date'  => $this->input->post('issue_date') ?: date('Y-m-d'),
                'due_date'    => $this->input->post('due_date') ?: date('Y-m-d', strtotime('+30 days')),
                'tax_rate'    => $this->input->post('tax_rate') ?: 0,
                'discount'    => $this->input->post('discount') ?: 0,
                'notes'       => $this->input->post('notes', TRUE),
                'status'      => 'draft',
                'created_by'  => $this->current_user->id,
            ];
            $id = $this->Invoice_model->create($insert);

            // Save items
            $services = $this->input->post('service');
            $quantities = $this->input->post('quantity');
            $prices = $this->input->post('price');
            
            if ($services) {
                $items = [];
                for ($i = 0; $i < count($services); $i++) {
                    if (!empty($services[$i])) {
                        $items[] = [
                            'service'  => $services[$i],
                            'quantity' => $quantities[$i] ?: 1,
                            'price'    => $prices[$i] ?: 0,
                        ];
                    }
                }
                $this->Invoice_model->save_items($id, $items);
            }

            $this->Invoice_model->recalculate($id);
            $this->log_activity('created', 'invoice', $id, 'created invoice');
            $this->session->set_flashdata('success', 'Invoice created successfully.');
            redirect('invoices/view/' . $id);
        }

        $data['title'] = 'Create Invoice';
        $data['clients'] = $this->Client_model->get_dropdown();
        $data['projects'] = $this->Project_model->get_dropdown();
        $this->render('invoices/form', $data);
    }

    public function edit($id) {
        $data['invoice'] = $this->Invoice_model->get($id);
        if (!$data['invoice']) show_404();

        if ($this->input->method() === 'post') {
            $update = [
                'client_id'  => $this->input->post('client_id') ?: null,
                'project_id' => $this->input->post('project_id') ?: null,
                'issue_date' => $this->input->post('issue_date'),
                'due_date'   => $this->input->post('due_date'),
                'tax_rate'   => $this->input->post('tax_rate') ?: 0,
                'discount'   => $this->input->post('discount') ?: 0,
                'notes'      => $this->input->post('notes', TRUE),
                'status'     => $this->input->post('status'),
            ];
            $this->Invoice_model->update($id, $update);

            // Save items
            $services = $this->input->post('service');
            $quantities = $this->input->post('quantity');
            $prices = $this->input->post('price');
            
            if ($services) {
                $items = [];
                for ($i = 0; $i < count($services); $i++) {
                    if (!empty($services[$i])) {
                        $items[] = [
                            'service'  => $services[$i],
                            'quantity' => $quantities[$i] ?: 1,
                            'price'    => $prices[$i] ?: 0,
                        ];
                    }
                }
                $this->Invoice_model->save_items($id, $items);
            }

            $this->Invoice_model->recalculate($id);
            $this->log_activity('updated', 'invoice', $id, 'updated invoice');
            $this->session->set_flashdata('success', 'Invoice updated.');
            redirect('invoices/view/' . $id);
        }

        $data['title'] = 'Edit Invoice';
        $data['items'] = $this->Invoice_model->get_items($id);
        $data['clients'] = $this->Client_model->get_dropdown();
        $data['projects'] = $this->Project_model->get_dropdown();
        $this->render('invoices/form', $data);
    }

    public function view($id) {
        $data['invoice'] = $this->Invoice_model->get($id);
        if (!$data['invoice']) show_404();
        
        $data['title'] = 'Invoice: ' . $data['invoice']->invoice_number;
        $data['items'] = $this->Invoice_model->get_items($id);
        $data['payments'] = $this->Invoice_model->get_payments($id);
        $this->render('invoices/view', $data);
    }

    public function delete($id) {
        $this->require_role(['admin']);
        $this->Invoice_model->delete($id);
        $this->log_activity('deleted', 'invoice', $id, 'deleted an invoice');
        $this->session->set_flashdata('success', 'Invoice deleted.');
        redirect('invoices');
    }

    public function add_payment($invoice_id) {
        if ($this->input->method() === 'post') {
            $data = [
                'invoice_id'   => $invoice_id,
                'amount'       => $this->input->post('amount'),
                'payment_date' => $this->input->post('payment_date') ?: date('Y-m-d'),
                'method'       => $this->input->post('method') ?: 'bank_transfer',
                'reference'    => $this->input->post('reference', TRUE),
                'notes'        => $this->input->post('notes', TRUE),
            ];
            $this->Invoice_model->add_payment($data);
            $this->log_activity('payment', 'invoice', $invoice_id, 'added payment of ₹' . number_format($data['amount']));
            $this->session->set_flashdata('success', 'Payment recorded.');
        }
        redirect('invoices/view/' . $invoice_id);
    }

    public function print_invoice($id) {
        $data['invoice'] = $this->Invoice_model->get($id);
        if (!$data['invoice']) show_404();
        $data['items'] = $this->Invoice_model->get_items($id);
        $data['payments'] = $this->Invoice_model->get_payments($id);
        $this->load->view('invoices/print', $data);
    }
}
