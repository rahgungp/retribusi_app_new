<?php
namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index(): string|\CodeIgniter\HTTP\ResponseInterface
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login', [
            'title'  => 'Login — Sistem Retribusi Desa Adat',
            'errors' => session()->getFlashdata('errors') ?? [],
            'error'  => session()->getFlashdata('error'),
        ]);
    }

    public function postLogin(): \CodeIgniter\HTTP\ResponseInterface
    {
        if (!$this->validate([
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ])) {
            $this->logSecurityEvent(
                eventType: 'INPUT_VALIDATION_FAILED',
                decision: 'REJECTED',
                severity: 'low',
                description: 'Form login tidak lolos validasi input.',
                context: ['errors' => $this->validator->getErrors()],
            );
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->where('email', $this->request->getPost('email'))->first();

        if (!$user || !password_verify($this->request->getPost('password'), $user['password'])) {
            $this->logSecurityEvent(
                eventType: 'LOGIN_FAILED',
                decision: 'REJECTED',
                severity: 'medium',
                description: 'Percobaan login gagal untuk email: ' . $this->request->getPost('email'),
            );
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'nama'      => $this->aes->decrypt($user['nama_terenkripsi'] ?? '') ?: $user['email'],
            'role'      => $user['role'],
        ]);

        $this->blockchain->addBlock(
            txRef: 'LOGIN-' . $user['id'] . '-' . time(),
            eventType: 'LOGIN',
            data: ['user_id' => $user['id'], 'ip' => $this->request->getIPAddress()],
        );

        return redirect()->to('/dashboard');
    }

    public function logout(): \CodeIgniter\HTTP\ResponseInterface
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function register(): string|\CodeIgniter\HTTP\ResponseInterface
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register', [
            'title'  => 'Daftar Akun',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function postRegister(): \CodeIgniter\HTTP\ResponseInterface
    {
        if (!$this->validate([
            'nama'             => 'required|min_length[3]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $model->insert([
            'nama_terenkripsi' => $this->aes->encrypt($this->request->getPost('nama')),
            'email'            => $this->request->getPost('email'),
            'password'         => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'             => 'Petugas',
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }
}
