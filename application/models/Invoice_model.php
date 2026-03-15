<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_model extends CI_Model {

    protected $table = 'invoices';

    public function get($id) {
        return $this->db->select('invoices.*, clients.name as client_name, clients.company, clients.email as client_email, clients.address as client_address, clients.tax_id as client_tax_id, projects.name as project_name')
                        ->join('clients', 'clients.id = invoices.client_id', 'left')
                        ->join('projects', 'projects.id = invoices.project_id', 'left')
                        ->where('invoices.id', $id)
                        ->get($this->table)->row();
    }

    public function get_all($filters = []) {
        $this->db->select('invoices.*, clients.name as client_name')
                 ->join('clients', 'clients.id = invoices.client_id', 'left');
        
        if (!empty($filters['status'])) $this->db->where('invoices.status', $filters['status']);
        if (!empty($filters['client_id'])) $this->db->where('invoices.client_id', $filters['client_id']);
        
        return $this->db->order_by('invoices.created_at', 'DESC')->get($this->table)->result();
    }

    public function create($data) {
        $data['invoice_number'] = $this->generate_invoice_number();
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function generate_invoice_number() {
        $prefix = 'INV-' . date('Ym') . '-';
        $last = $this->db->select('invoice_number')
                         ->like('invoice_number', $prefix, 'after')
                         ->order_by('id', 'DESC')
                         ->limit(1)
                         ->get($this->table)->row();
        
        if ($last) {
            $num = intval(substr($last->invoice_number, -4)) + 1;
        } else {
            $num = 1;
        }
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    // Invoice items
    public function get_items($invoice_id) {
        return $this->db->where('invoice_id', $invoice_id)
                        ->order_by('item_order', 'ASC')
                        ->get('invoice_items')->result();
    }

    public function save_items($invoice_id, $items) {
        $this->db->where('invoice_id', $invoice_id)->delete('invoice_items');
        
        foreach ($items as $index => $item) {
            $item['invoice_id'] = $invoice_id;
            $item['item_order'] = $index;
            $item['total'] = $item['quantity'] * $item['price'];
            $this->db->insert('invoice_items', $item);
        }
    }

    public function recalculate($invoice_id) {
        $items = $this->get_items($invoice_id);
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item->total;
        }
        
        $invoice = $this->get($invoice_id);
        $tax_amount = $subtotal * ($invoice->tax_rate / 100);
        $total = $subtotal + $tax_amount - $invoice->discount;
        
        return $this->update($invoice_id, [
            'subtotal'   => $subtotal,
            'tax_amount' => $tax_amount,
            'total'      => $total
        ]);
    }

    // Payments
    public function get_payments($invoice_id) {
        return $this->db->where('invoice_id', $invoice_id)
                        ->order_by('payment_date', 'DESC')
                        ->get('payments')->result();
    }

    public function add_payment($data) {
        $this->db->insert('payments', $data);
        
        // Check if fully paid
        $invoice = $this->get($data['invoice_id']);
        $paid = $this->db->select('SUM(amount) as total_paid')
                         ->where('invoice_id', $data['invoice_id'])
                         ->get('payments')->row()->total_paid;
        
        if ($paid >= $invoice->total) {
            $this->update($data['invoice_id'], ['status' => 'paid']);
        } else {
            $this->update($data['invoice_id'], ['status' => 'partially_paid']);
        }
        
        return $this->db->insert_id();
    }

    // Stats
    public function revenue_this_month() {
        $result = $this->db->select('SUM(total) as revenue')
                           ->where('status', 'paid')
                           ->where('MONTH(issue_date)', date('m'))
                           ->where('YEAR(issue_date)', date('Y'))
                           ->get($this->table)->row();
        return $result ? ($result->revenue ?? 0) : 0;
    }

    public function monthly_revenue_chart() {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-{$i} months"));
            $result = $this->db->select('SUM(total) as revenue')
                               ->where('status', 'paid')
                               ->where("DATE_FORMAT(issue_date, '%Y-%m') =", $month)
                               ->get($this->table)->row();
            $data[] = [
                'month' => date('M Y', strtotime("-{$i} months")),
                'revenue' => $result ? ($result->revenue ?? 0) : 0
            ];
        }
        return $data;
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function search($term) {
        return $this->db->select('invoices.*, clients.name as client_name')
                        ->join('clients', 'clients.id = invoices.client_id', 'left')
                        ->group_start()
                        ->like('invoices.invoice_number', $term)
                        ->or_like('clients.name', $term)
                        ->group_end()
                        ->limit(10)
                        ->get($this->table)->result();
    }
}
