<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($email, $password) {
        // Menggunakan plain text karena kolom password di DB berukuran kecil (50)
        // dan sesuai dengan instruksi user untuk tidak mengubah database.
        $user = $this->db->get_where('users', ['email' => $email, 'password' => $password])->row_array();
        return $user;
    }

    public function register($data) {
        return $this->db->insert('users', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row_array();
    }

    public function get_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row_array();
    }

    public function email_exists($email) {
        return $this->db->get_where('users', ['email' => $email])->num_rows() > 0;
    }
}
