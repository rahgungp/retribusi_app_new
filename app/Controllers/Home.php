<?php
namespace App\Controllers;

class Home extends BaseController
{
    public function index(): \CodeIgniter\HTTP\ResponseInterface
    {
        return redirect()->to(session()->get('logged_in') ? '/dashboard' : '/login');
    }

    public function setLang(string $locale): \CodeIgniter\HTTP\ResponseInterface
    {
        if (in_array($locale, ['id', 'en'])) {
            session()->set('locale', $locale);
        }
        return redirect()->back();
    }
}
