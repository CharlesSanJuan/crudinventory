<?php
class Order_model extends CI_Model
{
    public function create_order($order_data, $cart_items)
    {
        $this->db->trans_start();

        // Insert order
        $this->db->insert('orders', $order_data);
        $order_id = $this->db->insert_id();

        // Insert order items
        
        if (!isset($this->Inventory_model)) {
            $this->load->model('Inventory_model');
        }

        foreach ($cart_items as $item) {
            $order_item = [
                'order_id' => $order_id,
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'size' => isset($item['size']) ? $item['size'] : null,
                'color' => isset($item['color']) ? $item['color'] : null,
            ];
            $this->db->insert('order_items', $order_item);

            // Deduct from matrix_qty and main quantity
            $product = $this->Inventory_model->get($item['product_id']);
            if ($product) {
                $matrix = isset($product['matrix_qty']) ? json_decode($product['matrix_qty'], true) : [];
                $size = isset($item['size']) ? $item['size'] : null;
                $color = isset($item['color']) ? $item['color'] : null;

                // Deduct from matrix if size/color are set
                if ($size && $color && isset($matrix[$size][$color])) {
                    $matrix[$size][$color] = max(0, $matrix[$size][$color] - $item['quantity']);
                }

                // Recalculate main quantity as sum of all matrix values
                $new_qty = 0;
                foreach ($matrix as $sz => $colorArr) {
                    foreach ($colorArr as $clr => $val) {
                        $new_qty += (int)$val;
                    }
                }

                $this->Inventory_model->update($item['product_id'], [
                    'matrix_qty' => json_encode($matrix),
                    'quantity' => $new_qty
                ]);
            }
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            return false;
        }
        return $order_id;
    }

    public function get_all_orders_with_items()
    {
        $orders = $this->db->order_by('created_at', 'DESC')->get('orders')->result_array();
        foreach ($orders as &$order) {
            $order['items'] = $this->db->get_where('order_items', ['order_id' => $order['id']])->result_array();
        }
        return $orders;
    }
}
