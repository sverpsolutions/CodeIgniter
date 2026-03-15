<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Lead_model', 'Client_model', 'Deal_model', 'Project_model', 'Task_model', 'Invoice_model', 'Activity_model']);
    }

    public function index() {
        $data['title'] = 'Dashboard';
        
        // Stats
        $data['total_leads']    = $this->Lead_model->count_all();
        $data['total_clients']  = $this->Client_model->count_all();
        $data['active_deals']   = $this->Deal_model->count_active();
        $data['revenue_month']  = $this->Invoice_model->revenue_this_month();
        $data['pending_tasks']  = $this->Task_model->count_pending();
        $data['total_projects'] = $this->Project_model->count_all();

        // Chart data
        $data['monthly_revenue']  = $this->Invoice_model->monthly_revenue_chart();
        $data['lead_sources']     = $this->Lead_model->count_by_source();
        $data['deal_stages']      = $this->Deal_model->count_by_stage();
        $data['lead_statuses']    = $this->Lead_model->count_by_status();

        // Recent activity
        $data['recent_activities'] = $this->Activity_model->get_recent(10);
        $data['recent_leads']      = $this->Lead_model->get_recent(5);
        $data['upcoming_tasks']    = $this->Task_model->get_upcoming(5);

        $this->render('dashboard/index', $data);
    }
}
