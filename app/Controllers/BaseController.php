<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class BaseController extends Controller
{
    protected $helpers = ['form', 'url', 'session'];
    protected $session;
    protected $userModel;
    protected $bloodRequestModel;
    protected $donationModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        $this->session = \Config\Services::session();
        $this->userModel = new \App\Models\UserModel();
        $this->bloodRequestModel = new \App\Models\BloodRequestModel();
        $this->donationModel = new \App\Models\DonationModel();
    }

    protected function isLoggedIn()
    {
        return $this->session->get('logged_in');
    }

    protected function isAdmin()
    {
        return $this->session->get('user_role') === 'admin';
    }

    protected function getBloodTypes()
    {
        return $this->userModel->getBloodTypes();
    }
}