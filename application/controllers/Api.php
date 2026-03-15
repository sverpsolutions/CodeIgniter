<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Global search across all modules
     */
    public function search() {
        $q = $this->input->get('q', TRUE);
        if (!$q || strlen($q) < 2) {
            echo json_encode(['results' => []]);
            return;
        }

        $results = [];

        // Search Leads
        $this->load->model('Lead_model');
        $leads = $this->Lead_model->search($q);
        foreach ($leads as $l) {
            $results[] = [
                'type' => 'Lead',
                'type_class' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400',
                'title' => $l->name . ($l->company ? " ({$l->company})" : ''),
                'url' => base_url('leads/view/' . $l->id)
            ];
        }

        // Search Clients
        $this->load->model('Client_model');
        $clients = $this->Client_model->search($q);
        foreach ($clients as $c) {
            $results[] = [
                'type' => 'Client',
                'type_class' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400',
                'title' => $c->name . ($c->company ? " ({$c->company})" : ''),
                'url' => base_url('clients/view/' . $c->id)
            ];
        }

        // Search Projects
        $this->load->model('Project_model');
        $projects = $this->Project_model->search($q);
        foreach ($projects as $p) {
            $results[] = [
                'type' => 'Project',
                'type_class' => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-500/20 dark:text-cyan-400',
                'title' => $p->name,
                'url' => base_url('projects/view/' . $p->id)
            ];
        }

        // Search Invoices
        $this->load->model('Invoice_model');
        $invoices = $this->Invoice_model->search($q);
        foreach ($invoices as $inv) {
            $results[] = [
                'type' => 'Invoice',
                'type_class' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400',
                'title' => $inv->invoice_number . ($inv->client_name ? " - {$inv->client_name}" : ''),
                'url' => base_url('invoices/view/' . $inv->id)
            ];
        }

        // Search Deals
        $this->load->model('Deal_model');
        $deals = $this->Deal_model->search($q);
        foreach ($deals as $d) {
            $results[] = [
                'type' => 'Deal',
                'type_class' => 'bg-violet-100 text-violet-700 dark:bg-violet-500/20 dark:text-violet-400',
                'title' => $d->title,
                'url' => base_url('deals/edit/' . $d->id)
            ];
        }

        echo json_encode(['results' => array_slice($results, 0, 15)]);
    }

    /**
     * Dashboard stats API
     */
    public function dashboard_stats() {
        $this->load->model(['Lead_model', 'Client_model', 'Deal_model', 'Invoice_model', 'Task_model', 'Project_model']);
        
        echo json_encode([
            'total_leads'   => $this->Lead_model->count_all(),
            'total_clients' => $this->Client_model->count_all(),
            'active_deals'  => $this->Deal_model->count_active(),
            'revenue_month' => $this->Invoice_model->revenue_this_month(),
            'pending_tasks' => $this->Task_model->count_pending(),
            'total_projects'=> $this->Project_model->count_all(),
        ]);
    }

    /**
     * Notifications API
     */
    public function notifications() {
        $action = $this->input->get('action');
        
        if ($action === 'mark_all_read') {
            $this->Notification_model->mark_all_read($this->current_user->id);
            echo json_encode(['success' => true]);
            return;
        }

        $notifications = $this->Notification_model->get_all($this->current_user->id);
        echo json_encode(['notifications' => $notifications]);
    }

    /**
     * Lead status update (for Kanban drag & drop)
     */
    public function leads($action = '') {
        if ($action === 'update_status') {
            $this->load->model('Lead_model');
            $id = $this->input->post('id');
            $status = $this->input->post('status');
            $this->Lead_model->update_status($id, $status);
            $this->log_activity('updated', 'lead', $id, 'moved lead to "' . $status . '"');
            echo json_encode(['success' => true]);
        }
    }

    /**
     * Deal stage update (for Kanban drag & drop)
     */
    public function deals($action = '') {
        if ($action === 'update_stage') {
            $this->load->model('Deal_model');
            $id = $this->input->post('id');
            $stage = $this->input->post('stage');
            $this->Deal_model->update_stage($id, $stage);
            $this->log_activity('updated', 'deal', $id, 'moved deal to "' . $stage . '"');
            echo json_encode(['success' => true]);
        }
    }
}
