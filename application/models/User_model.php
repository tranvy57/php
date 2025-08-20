<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $table = 'users';

    private function assert_table_exists(): void
    {
        if (! $this->db->table_exists($this->table)) {
            throw new Exception("Table '{$this->table}' does not exist", 500);
        }
    }

    public function get_all_users(): array
    {
        $this->assert_table_exists();

        $this->db->select('*');
        $query = $this->db->get($this->table);

        $error = $this->db->error();
        if ($error['code'] !== 0) {
            throw new Exception('DB error: ' . $error['message'], 500);
        }

        $rows = $query->result_array();
        $query->free_result();
        return $rows;
    }

    public function get_user($id): array
    {
        $this->assert_table_exists();

        $query = $this->db->get_where($this->table, ['id' => (int)$id]);

        $error = $this->db->error();
        if ($error['code'] !== 0) {
            throw new Exception('DB error: ' . $error['message'], 500);
        }

        if ($query->num_rows() === 0) {
            throw new Exception('User not found', 404);
        }

        $row = $query->row_array();
        $query->free_result();
        return $row;
    }

    public function insert_user(array $data): int
    {
        $this->assert_table_exists();

        $this->db->insert($this->table, $data);
        $error = $this->db->error();
        if ($error['code'] !== 0) {
            throw new Exception('Insert failed: ' . $error['message'], 500);
        }

        return (int)$this->db->insert_id();
    }

    public function update_user($id, array $data): int
    {
        $this->assert_table_exists();

        $this->db->where('id', (int)$id)->update($this->table, $data);
        $error = $this->db->error();
        if ($error['code'] !== 0) {
            throw new Exception('Update failed: ' . $error['message'], 500);
        }

        return $this->db->affected_rows();
    }

    public function delete_user($id): int
    {
        $this->assert_table_exists();

        $this->db->where('id', (int)$id)->delete($this->table);
        $error = $this->db->error();
        if ($error['code'] !== 0) {
            throw new Exception('Delete failed: ' . $error['message'], 500);
        }

        return $this->db->affected_rows();
    }
}
