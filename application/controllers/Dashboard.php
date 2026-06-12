<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('login')) {
            redirect('login');
        }
        $this->load->model('Monitoring_model');
        $this->load->library('form_validation');
    }

    public function index() {
        $user_id = $this->session->userdata('user_id');
        
        $data['total_data'] = $this->Monitoring_model->count_by_user($user_id);
        $data['count_lancar'] = $this->Monitoring_model->count_by_status($user_id, 'Lancar');
        $data['count_padat'] = $this->Monitoring_model->count_by_status($user_id, 'Padat');
        $data['count_macet'] = $this->Monitoring_model->count_by_status($user_id, 'Macet');
        
        $data['monitoring'] = $this->Monitoring_model->get_by_user($user_id);
        
        $data['edit'] = [
            "id"=>"",
            "lokasi_cctv"=>"",
            "waktu_monitoring"=>"",
            "jumlah_kendaraan"=>"",
            "status_kemacetan"=>"",
            "deskripsi"=>"",
            "foto_bukti"=>""
        ];

        if ($this->input->get('edit')) {
            $res = $this->Monitoring_model->get_by_id($this->input->get('edit'));
            if ($res) {
                // Jika waktu_monitoring adalah integer (timestamp), konversi ke format input
                if (is_numeric($res['waktu_monitoring'])) {
                    $res['waktu_monitoring'] = date('Y-m-d\TH:i', $res['waktu_monitoring']);
                }
                $data['edit'] = $res;
            }
        }

        $this->load->view('dashboard/index', $data);
    }

    public function save() {
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('id');
        
        $this->form_validation->set_rules('lokasi_cctv', 'Lokasi CCTV', 'required');
        $this->form_validation->set_rules('waktu_monitoring', 'Waktu Monitoring', 'required');
        $this->form_validation->set_rules('jumlah_kendaraan', 'Jumlah Kendaraan', 'required|numeric');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->index();
            return;
        }

        $jumlah = (int)$this->input->post('jumlah_kendaraan');
        
        if ($jumlah >= 0 && $jumlah <= 20) {
            $status = 'Lancar';
        } elseif ($jumlah >= 21 && $jumlah <= 50) {
            $status = 'Padat';
        } else {
            $status = 'Macet';
        }

        $foto = $this->input->post('foto_lama');

        if (!empty($_FILES['foto_bukti']['name'])) {
            $config['upload_path']   = './assets/uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['file_name']     = time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto_bukti')) {
                $upload_data = $this->upload->data();
                $foto = $upload_data['file_name'];
                
                if ($id && $this->input->post('foto_lama')) {
                    $old_foto = $this->input->post('foto_lama');
                    if (file_exists('./assets/uploads/' . $old_foto)) {
                        unlink('./assets/uploads/' . $old_foto);
                    }
                }
            }
        }

        // Karena waktu_monitoring di DB user adalah int(11), kita simpan sebagai timestamp
        $waktu = strtotime($this->input->post('waktu_monitoring'));

        $data = [
            'user_id' => $user_id,
            'lokasi_cctv' => $this->input->post('lokasi_cctv'),
            'waktu_monitoring' => $waktu,
            'jumlah_kendaraan' => $jumlah,
            'status_kemacetan' => $status,
            'deskripsi' => $this->input->post('deskripsi'),
            'foto_bukti' => $foto
        ];

        if ($id) {
            $this->Monitoring_model->update($id, $data);
            $this->session->set_flashdata('success', 'Data berhasil diupdate!');
        } else {
            $this->Monitoring_model->insert($data);
            $this->session->set_flashdata('success', 'Data berhasil disimpan!');
        }

        redirect('dashboard');
    }

    public function delete($id = NULL) {
        if ($id === NULL) {
            redirect('dashboard');
        }

        // Logging untuk debug
        log_message('error', 'Mencoba menghapus ID: ' . $id);

        $data = $this->Monitoring_model->get_by_id($id);
        
        if ($data) {
            // Cek apakah data ini milik user yang sedang login (keamanan tambahan)
            if ($data['user_id'] == $this->session->userdata('user_id')) {
                if ($data['foto_bukti'] && file_exists('./assets/uploads/' . $data['foto_bukti'])) {
                    unlink('./assets/uploads/' . $data['foto_bukti']);
                }

                $this->Monitoring_model->delete($id);
                $this->session->set_flashdata('success', 'Data berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menghapus data ini!');
            }
        }

        redirect('dashboard');
    }
}
