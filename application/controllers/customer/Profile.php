<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

  public function __construct(){
    parent::__construct();
    if(!$this->session->userdata('nama')){
      redirect('auth/login');
    }
    $this->load->model('rental_model');
    $this->load->library('form_validation');
  }

  // Halaman profil dengan data customer
  public function index(){
    $username = $this->session->userdata('username');
    $data['customer'] = $this->rental_model->get_profile($username);

    $this->load->view('templates_customer/header');
    $this->load->view('templates_customer/profile', $data);
    $this->load->view('templates_customer/footer');
  }

  // Proses update profile
  public function update_profile(){
    $this->form_validation->set_rules('nama', 'Nama', 'required');
    $this->form_validation->set_rules('username', 'Username', 'required|callback_username_check');
    $this->form_validation->set_rules('no_ktp', 'No KTP', 'required|numeric');
    $this->form_validation->set_rules('alamat', 'Alamat', 'required');
    $this->form_validation->set_rules('no_telepon', 'No Telepon', 'required|numeric');

    if($this->form_validation->run() == FALSE){
      $this->index();
    } else {
      $old_username = $this->session->userdata('username');
      $new_username = $this->input->post('username');

      $data = [
        'nama'       => $this->input->post('nama'),
        'username'   => $new_username,
        'no_ktp'     => $this->input->post('no_ktp'),
        'alamat'     => $this->input->post('alamat'),
        'gender'     => $this->input->post('gender'),
        'no_telepon' => $this->input->post('no_telepon'),
      ];

      $this->rental_model->update_profile_customer($old_username, $data);

      // Update session username jika berubah
      if($old_username != $new_username){
        $this->session->set_userdata('username', $new_username);
      }

      $this->session->set_flashdata('pesan', 'Profile berhasil diupdate');
      redirect('customer/profile');
    }
  }

  // Validasi username unik saat update
  public function username_check($username){
    $old_username = $this->session->userdata('username');
    if($username != $old_username){
      $exists = $this->db->get_where('customer', ['username' => $username])->num_rows();
      if($exists > 0){
        $this->form_validation->set_message('username_check', 'Username sudah digunakan, silakan pilih username lain.');
        return FALSE;
      }
    }
    return TRUE;
  }

  // Proses ganti password
  public function change_password(){
    $this->form_validation->set_rules('password_lama', 'Password Lama', 'required');
    $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|min_length[6]');
    $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password_baru]');

    if($this->form_validation->run() == FALSE){
      $this->index();
    } else {
      $username = $this->session->userdata('username');
      $password_lama = $this->input->post('password_lama');
      $password_baru = $this->input->post('password_baru');

      // Cek apakah password lama sesuai
      $user = $this->rental_model->cek_login($username, md5($password_lama));
      if(!$user){
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Password lama salah!</div>');
        redirect('customer/profile');
      } else {
        // Update password baru
        $this->rental_model->update_password_customer($username, $password_baru);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Password berhasil diubah!</div>');
        redirect('customer/profile');
      }
    }
  }

}
