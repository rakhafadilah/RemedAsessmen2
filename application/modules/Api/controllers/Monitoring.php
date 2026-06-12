<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monitoring extends MX_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Monitoring_model');
        $this->load->library('upload');
    }

    private function response($data, $status = 200)
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function parse_input()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method === 'POST') {
            return array_merge($_POST, $_FILES);
        }
        
        // For PUT/DELETE, handle multipart or json
        $raw = file_get_contents('php://input');
        $json = json_decode($raw, true);
        if ($json) return $json;

        parse_str($raw, $parsed);
        return $parsed;
    }

    public function index($id = null)
    {
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {
            case 'GET':
                if ($id) {
                    $this->get_one($id);
                } else {
                    $this->get_all();
                }
                break;
            case 'POST':
                $this->create();
                break;
            case 'PUT':
                $this->update($id);
                break;
            case 'DELETE':
                $this->delete($id);
                break;
            default:
                $this->response(['message' => 'Method not allowed'], 405);
                break;
        }
    }

    private function get_all()
    {
        $user_id = $this->input->get('user_id');
        if ($user_id) {
            $data = $this->Monitoring_model->get_by_user($user_id);
        } else {
            $data = $this->Monitoring_model->get_all();
        }
        $this->response(['status' => 'success', 'data' => $data]);
    }

    private function get_one($id)
    {
        $data = $this->Monitoring_model->get_by_id($id);
        if ($data) {
            $this->response(['status' => 'success', 'data' => $data]);
        } else {
            $this->response(['status' => 'error', 'message' => 'Data not found'], 404);
        }
    }

    private function create()
    {
        $input = $this->parse_input();
        
        // Simple logic for status
        $jumlah = (int)($input['jumlah_kendaraan'] ?? 0);
        if ($jumlah <= 20) $status = 'Lancar';
        elseif ($jumlah <= 50) $status = 'Padat';
        else $status = 'Macet';

        $data = [
            'user_id' => $input['user_id'] ?? 1, // Default to user 1 for API demo
            'lokasi_cctv' => $input['lokasi_cctv'] ?? '',
            'jumlah_kendaraan' => $jumlah,
            'status_kemacetan' => $status,
            'deskripsi' => $input['deskripsi'] ?? '',
            'waktu_monitoring' => $input['waktu_monitoring'] ?? date('Y-m-d H:i:s'),
            'foto_bukti' => ''
        ];

        // Handle upload in API if file sent
        if (!empty($_FILES['foto_bukti']['name'])) {
            $config['upload_path']   = './assets/uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['file_name']     = time();
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_bukti')) {
                $data['foto_bukti'] = $this->upload->data('file_name');
            }
        }

        $id = $this->Monitoring_model->insert($data);
        $this->response(['status' => 'success', 'message' => 'Data created', 'id' => $id], 201);
    }

    private function update($id)
    {
        if (!$id) $this->response(['message' => 'ID required'], 400);
        
        $input = $this->parse_input();
        $old_data = $this->Monitoring_model->get_by_id($id);
        if (!$old_data) $this->response(['message' => 'Data not found'], 404);

        $jumlah = isset($input['jumlah_kendaraan']) ? (int)$input['jumlah_kendaraan'] : $old_data['jumlah_kendaraan'];
        if ($jumlah <= 20) $status = 'Lancar';
        elseif ($jumlah <= 50) $status = 'Padat';
        else $status = 'Macet';

        $data = [
            'lokasi_cctv' => $input['lokasi_cctv'] ?? $old_data['lokasi_cctv'],
            'jumlah_kendaraan' => $jumlah,
            'status_kemacetan' => $status,
            'deskripsi' => $input['deskripsi'] ?? $old_data['deskripsi'],
            'waktu_monitoring' => $input['waktu_monitoring'] ?? $old_data['waktu_monitoring']
        ];

        $this->Monitoring_model->update($id, $data);
        $this->response(['status' => 'success', 'message' => 'Data updated']);
    }

    private function delete($id)
    {
        if (!$id) $this->response(['message' => 'ID required'], 400);
        
        $data = $this->Monitoring_model->get_by_id($id);
        if ($data) {
            if ($data['foto_bukti'] && file_exists('./assets/uploads/' . $data['foto_bukti'])) {
                unlink('./assets/uploads/' . $data['foto_bukti']);
            }
            $this->Monitoring_model->delete($id);
            $this->response(['status' => 'success', 'message' => 'Data deleted']);
        } else {
            $this->response(['message' => 'Data not found'], 404);
        }
    }
}
