<?php

class Rental_model extends CI_Model{

  public function get_data($table){
    return $this->db->get($table);
  }

  public function get_where($where, $table){
    return $this->db->get_where($table, $where);
  }

  public function insert_data($data, $table){
    $this->db->insert($table, $data);
  }

  public function update_data($table, $data, $where){
    $this->db->update($table, $data, $where);
  }

  public function ambil_id_mobil($id){
    $hasil = $this->db->where('id_mobil', $id)->get('mobil');

    if($hasil->num_rows() > 0){
      return $hasil->result();
    }
    else{
      return false;
    }
  }

  //cek login customer
  public function cek_login($username, $password){
    $result = $this->db->where('username', $username)
             ->where('password', $password)
             ->limit(1)
             ->get('customer');

    if($result->num_rows() > 0){
      return $result->row();
    }
    else{
      return FALSE;
    }
  }

  // Update password customer
  public function update_password_customer($username, $password){
    $this->db->where('username', $username);
    $this->db->update('customer', ['password' => md5($password)]);
  }

  public function update_profile_customer($username, $data){
    $this->db->where('username', $username);
    $this->db->update('customer', $data);
  }
  public function get_profile($username){
    return $this->db->get_where('customer', ['username' => $username])->row();
  }
  public function delete_data($where, $table){
    $this->db->where($where);
    $this->db->delete($table);
  }

  public function downloadPembayaran($id){
    $query = $this->db->get_where('transaksi', array('id_rental' => $id));
    return $query->row_array();
  }


}
