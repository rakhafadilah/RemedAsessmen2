<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monitoring_model extends CI_Model {

    public function get_all() {
        return $this->db->order_by('waktu_monitoring', 'DESC')->get('monitoring')->result_array();
    }

    public function get_by_user($user_id) {
        return $this->db->where('user_id', $user_id)->order_by('waktu_monitoring', 'DESC')->get('monitoring')->result_array();
    }

    public function get_by_id($id) {
        return $this->db->get_where('monitoring', ['id' => $id])->row_array();
    }

    public function insert($data) {
        return $this->db->insert('monitoring', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('monitoring', $data);
    }

    public function delete($id) {
        return $this->db->delete('monitoring', array('id' => $id));
    }

    public function count_by_user($user_id) {
        return $this->db->where('user_id', $user_id)->count_all_results('monitoring');
    }

    public function count_by_status($user_id, $status) {
        return $this->db->where(['user_id' => $user_id, 'status_kemacetan' => $status])->count_all_results('monitoring');
    }

    public function get_latest($user_id, $limit = 5) {
        return $this->db->where('user_id', $user_id)->order_by('waktu_monitoring', 'DESC')->limit($limit)->get('monitoring')->result_array();
    }
}
