<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Invoice_model', 'Lead_model', 'Client_model', 'Deal_model']);
    }

    public function index() {
        $data['title'] = 'Reports & Analytics';
        
        // Revenue data
        $data['monthly_revenue'] = $this->Invoice_model->monthly_revenue_chart();
        $data['total_revenue'] = $this->db->select('SUM(total) as total')
                                          ->where('status', 'paid')
                                          ->get('invoices')->row()->total ?? 0;
        $data['total_invoices'] = $this->Invoice_model->count_all();
        
        // Lead conversion
        $data['lead_statuses'] = $this->Lead_model->count_by_status();
        $data['total_leads'] = $this->Lead_model->count_all();
        
        // Deal data
        $data['deal_stages'] = $this->Deal_model->count_by_stage();
        $data['pipeline_value'] = $this->Deal_model->total_pipeline_value();
        
        $this->render('reports/index', $data);
    }
}
