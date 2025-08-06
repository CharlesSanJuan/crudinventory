<?php
class Hot_model extends CI_Model
{
    // Returns an array of product_id => total_sold for all time
    public function get_hot_products($threshold = 10)
    {
        $this->db->select('order_items.product_id, SUM(order_items.quantity) as total_sold');
        $this->db->from('order_items');
        $this->db->join('orders', 'orders.id = order_items.order_id');
        $this->db->group_by('order_items.product_id');
        $this->db->having('total_sold >', $threshold);
        $query = $this->db->get();
        $result = [];
        foreach ($query->result_array() as $row) {
            $result[$row['product_id']] = (int)$row['total_sold'];
        }
        return $result;
    }
}
