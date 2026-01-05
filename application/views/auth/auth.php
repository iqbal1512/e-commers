<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTOH CONTROLLER AUTH YANG BENAR
 * Simpan di: application/controllers/Auth.php
 * 
 * Atau jika struktur Anda berbeda (auth/Login.php dan auth/Register.php)
 * sesuaikan path-nya
 */

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('user_model'); // Sesuaikan dengan nama model Anda
    }

    /**
     * Halaman Login - Method untuk menampilkan halaman login
     */
    public function login() {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard'); // Sesuaikan dengan halaman setelah login
        }

        // Data untuk view
        $data = [
            'flash_message' => $this->session->flashdata('error_message'),
            'old_username' => $this->session->flashdata('old_username'),
            'redirection' => $this->input->get('redirect') ? true : false
        ];

        // Load view login
        $this->load->view('auth/login', $data);
    }

    /**
     * Proses Login
     */
    public function login_do_login() {
        // Set validation rules
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke halaman login
            $this->login();
        } else {
            // Ambil data dari form
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $remember = $this->input->post('remember_me');

            // Cek user di database
            $user = $this->user_model->get_user_by_username($username);

            if ($user && password_verify($password, $user->password)) {
                // Login berhasil
                $session_data = [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                    'email' => $user->email,
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($session_data);

                // Remember me (optional)
                if ($remember) {
                    // Set cookie untuk remember me
                    $this->input->set_cookie([
                        'name' => 'remember_token',
                        'value' => $user->id,
                        'expire' => 86400 * 30 // 30 hari
                    ]);
                }

                // Redirect ke dashboard atau halaman yang diminta
                $redirect = $this->input->get('redirect');
                if ($redirect) {
                    redirect($redirect);
                } else {
                    redirect('dashboard'); // Sesuaikan dengan halaman Anda
                }
            } else {
                // Login gagal
                $this->session->set_flashdata('error_message', 'Username atau password salah!');
                $this->session->set_flashdata('old_username', $username);
                redirect('auth/login');
            }
        }
    }

    /**
     * Halaman Register - Method untuk menampilkan halaman register
     */
    public function register() {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        // Load view register
        $this->load->view('auth/register');
    }

    /**
     * Proses Registrasi
     */
    public function register_verify() {
        // Set validation rules
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|max_length[16]|is_unique[users.username]', [
            'required' => 'Username harus diisi',
            'min_length' => 'Username minimal 4 karakter',
            'max_length' => 'Username maksimal 16 karakter',
            'is_unique' => 'Username sudah digunakan'
        ]);
        
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]', [
            'required' => 'Password harus diisi',
            'min_length' => 'Password minimal 6 karakter'
        ]);
        
        $this->form_validation->set_rules('name', 'Nama Lengkap', 'required|trim', [
            'required' => 'Nama lengkap harus diisi'
        ]);
        
        $this->form_validation->set_rules('phone_number', 'No. HP', 'required|trim|min_length[9]|max_length[15]|numeric', [
            'required' => 'No. HP harus diisi',
            'min_length' => 'No. HP minimal 9 digit',
            'max_length' => 'No. HP maksimal 15 digit',
            'numeric' => 'No. HP hanya boleh angka'
        ]);
        
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', [
            'required' => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'is_unique' => 'Email sudah terdaftar'
        ]);
        
        $this->form_validation->set_rules('address', 'Alamat', 'required|trim', [
            'required' => 'Alamat harus diisi'
        ]);

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal
            // PENTING: Cek dari mana form di-submit
            $referrer = $this->input->server('HTTP_REFERER');
            
            // Jika dari halaman register terpisah
            if (strpos($referrer, 'register') !== false) {
                $this->register();
            } else {
                // Jika dari slider di halaman login
                $this->login();
            }
        } else {
            // Proses registrasi
            $data = [
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'name' => $this->input->post('name'),
                'phone_number' => $this->input->post('phone_number'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address'),
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Insert ke database
            if ($this->user_model->register($data)) {
                // Registrasi berhasil
                $this->session->set_flashdata('success_message', 'Registrasi berhasil! Silahkan login.');
                redirect('auth/login');
            } else {
                // Registrasi gagal
                $this->session->set_flashdata('error_message', 'Registrasi gagal, silahkan coba lagi.');
                
                // Kembali ke halaman asal
                $referrer = $this->input->server('HTTP_REFERER');
                if (strpos($referrer, 'register') !== false) {
                    redirect('auth/register');
                } else {
                    redirect('auth/login');
                }
            }
        }
    }

    /**
     * Logout
     */
    public function logout() {
        // Hapus semua session
        $this->session->unset_userdata(['user_id', 'username', 'name', 'email', 'logged_in']);
        $this->session->sess_destroy();

        // Hapus cookie remember me
        delete_cookie('remember_token');

        // Set flash message
        $this->session->set_flashdata('success_message', 'Anda berhasil logout.');
        
        // Redirect ke login
        redirect('auth/login');
    }
}