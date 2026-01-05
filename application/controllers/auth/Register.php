<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {
    public function __construct()
    {
        parent::__construct();

        $this->load->library(['form_validation', 'encryption']);
        $this->load->model('auth/Register_model', 'register');
    }

    public function index()
    {
        $this->load->view('auth/register');
    }

    public function verify()
    {
        // Set styling untuk error validation agar rapi
        $this->form_validation->set_error_delimiters('<div class="text-danger font-weight-bold"><small>', '</small></div>');

        // Aturan validasi
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[4]|max_length[16]|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[4]');
        $this->form_validation->set_rules('name', 'Nama lengkap', 'required');
        $this->form_validation->set_rules('phone_number', 'No. HP', 'required|min_length[9]|max_length[16]|is_unique[customers.phone_number]');
        $this->form_validation->set_rules('email', 'Email', 'required|min_length[10]');
        $this->form_validation->set_rules('address', 'Alamat', 'required');

        if ($this->form_validation->run() === FALSE)
        {
            // Jika validasi gagal, kembali ke halaman register
            $this->index();
        }
        else
        {
            // Ambil data input
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $name = $this->input->post('name');
            $phone_number = $this->input->post('phone_number');
            $email = $this->input->post('email');
            $address = $this->input->post('address');

            // Hash password demi keamanan
            $password = password_hash($password, PASSWORD_BCRYPT);

            // Siapkan data user (tabel users)
            $user_data = array(
                'email' => $email,
                'username' => $username,
                'password' => $password,
                'role' => 'customer',
                'register_date' => date('Y-m-d H:i:s')
            );
            
            // Simpan ke database users dan ambil ID-nya
            $user = $this->register->register_user($user_data);

            // Siapkan data detail customer (tabel customers)
            $customer_data = array(
                'user_id' => $user,
                'name' => $name,
                'phone_number' => $phone_number,
                'address' => $address
            );

            // Simpan ke database customers
            $this->register->register_customer($customer_data);

            /* BAGIAN AUTO-LOGIN DIHAPUS 
               Agar user tidak langsung masuk ke dashboard
            */

            // Set pesan sukses menggunakan 'success_message' (sesuai dengan View Anda)
            $this->session->set_flashdata('success_message', 'Pendaftaran berhasil! Silakan login untuk melanjutkan.');

            // Arahkan ke halaman login (sesuaikan dengan route login Anda)
            redirect('auth/login');
        }
    }
}