 <?php
class Inventory_model extends CI_Model {

    public function get_all() {
        return $this->db->get('inventory')->result_array();
    }

    public function get($id) {
        return $this->db->get_where('inventory', ['id' => $id])->row_array();
    }

    public function insert($data) {
        return $this->db->insert('inventory', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('inventory', $data);
    }

    public function delete($id) {
        return $this->db->delete('inventory', ['id' => $id]);
    }
}
