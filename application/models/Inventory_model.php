 
<?php
class Inventory_model extends CI_Model
{

    public function get_all()
    {
        $this->db->where('is_valid', 1);
        $query = $this->db->get('inventory');
        return $query->result_array();
    }

    public function get($id)
    {
        $query = $this->db->get_where('inventory', array('id' => $id, 'is_valid' => 1));
        return $query->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('inventory', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('ID', $id);
        return $this->db->update('inventory', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->set('is_valid', 0);
        return $this->db->update('inventory');
    }

   public function get_page($per_page = 5, $offset = 0, $filters = [])
{
    $this->db->where('is_valid', 1);
    if (!empty($filters['name'])) {
        $this->db->like('product_name', $filters['name']);
    }
    if (!empty($filters['status'])) {
        if ($filters['status'] === 'in_stock') {
            $this->db->where('quantity > min_threshold');
        } elseif ($filters['status'] === 'low_stock') {
            $this->db->where('quantity >', 0)->where('quantity <= min_threshold');
        } elseif ($filters['status'] === 'out_stock') {
            $this->db->where('quantity <=', 0);
        }
    }
    $query = $this->db->get('inventory', $per_page, $offset);
    $products = $query->result_array();

    $this->db->reset_query();

    $this->db->where('is_valid', 1);
    if (!empty($filters['name'])) {
        $this->db->like('product_name', $filters['name']);
    }
    if (!empty($filters['status'])) {
        if ($filters['status'] === 'in_stock') {
            $this->db->where('quantity > min_threshold');
        } elseif ($filters['status'] === 'low_stock') {
            $this->db->where('quantity >', 0)->where('quantity <= min_threshold');
        } elseif ($filters['status'] === 'out_stock') {
            $this->db->where('quantity <=', 0);
        }
    }
    $total = $this->db->count_all_results('inventory');

    return ['products' => $products, 'total' => $total];
}
    public function get_product_sales_counts($start_date = null, $end_date = null)
    {
        $this->db->select('order_items.product_id, SUM(order_items.quantity) as total_sold');
        $this->db->from('order_items');
        $this->db->join('orders', 'orders.id = order_items.order_id');
        if ($start_date) {
            $this->db->where('orders.created_at >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('orders.created_at <=', $end_date);
        }
        $this->db->group_by('order_items.product_id');
        $query = $this->db->get();

        $result = [];
        foreach ($query->result_array() as $row) {
            $result[$row['product_id']] = (int)$row['total_sold'];
        }
        return $result;
    }
}
