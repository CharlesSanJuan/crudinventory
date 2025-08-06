<?php
class Cart_model extends CI_Model
{
    // ADD ITEM TO CART
    public function add($customer_id, $product_id, $quantity, $size = null, $color = null)
    {
        // CHECK IF ITEM ALREADY EXIST
        $this->db->where('customer_id', $customer_id);
        $this->db->where('product_id', $product_id);
        if ($size !== null) $this->db->where('size', $size);
        if ($color !== null) $this->db->where('color', $color);
        $existing = $this->db->get('cart_items')->row();

        if ($existing) {
            // UPDATE QUANTITY
            $this->db->where('customer_id', $customer_id);
            $this->db->where('product_id', $product_id);
            if ($size !== null) $this->db->where('size', $size);
            if ($color !== null) $this->db->where('color', $color);
            $this->db->update('cart_items', [
                'quantity' => $existing->quantity + $quantity
            ]);
        } else {
            // INSERT NEW ITEM
            $this->db->insert('cart_items', [
                'customer_id' => $customer_id,
                'product_id'  => $product_id,
                'quantity'    => $quantity,
                'size'        => $size,
                'color'       => $color
            ]);
        }
    }

  
    public function remove($customer_id, $product_id, $size = null, $color = null)
    {
        $this->db->where('customer_id', $customer_id);
        $this->db->where('product_id', $product_id);
        if ($size === "") $size = null;
        if ($color === "") $color = null;
        if ($size !== null) {
            $this->db->where('size', $size);
        } else {
            $this->db->where('size IS NULL', null, false);
        }
        if ($color !== null) {
            $this->db->where('color', $color);
        } else {
            $this->db->where('color IS NULL', null, false);
        }
        $this->db->delete('cart_items');
    }

    public function get_cart($customer_id)
    {
        return $this->db->select('cart_items.*, inventory.product_name, inventory.image, inventory.price')
                        ->from('cart_items')
                        ->join('inventory', 'inventory.ID = cart_items.product_id')
                        ->where('cart_items.customer_id', $customer_id)
                        ->get()
                        ->result_array();
    }

    // CLEAR ITEMS IN CART
    public function clear_cart($customer_id)
    {
        $this->db->where('customer_id', $customer_id);
        $this->db->delete('cart_items');
    }

    // TRANSFER CART FROM GUEST TO LOGGED IN USER
    public function transfer_guest_cart($guest_id, $customer_id)
    {
        $this->db->where('customer_id', $guest_id);
        $this->db->update('cart_items', ['customer_id' => $customer_id]);
    }
}
