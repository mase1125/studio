<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'html', 'setting', 'photo', 'lang', 'package'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->loadSettings();
        $this->loadCartCount();
    }

    protected function loadSettings()
    {
        // 使用 renderer 服務，傳入陣列
        service('renderer')->setData([
            'site_name' => setting_lang('site_name', 'Studio One 一號工作室', 'Studio One'),
            'site_description' => setting_lang('site_description', '專業學校攝影服務', 'Professional School Photography Services'),
            'contact_phone' => setting('contact_phone', '2385 0522 / 2385 0533'),
            'contact_email' => setting('contact_email', 'cs@studioone.hk'),
            'contact_address' => setting_lang('contact_address', '荃灣沙咀道29-35號科技廣場19樓1室', 'Unit 1, 19/F, Technology Plaza, 29-35 Sha Tsui Road, Tsuen Wan'),
            'facebook_url' => setting('facebook_url', '#'),
            'current_lang' => current_lang(),
        ]);
    }

    protected function loadCartCount()
    {
        // 傳入陣列，不要傳字串；套餐價格列不算一件商品
        service('renderer')->setData(['cart_count' => cart_item_count()]);
    }

    protected function getCartCount()
    {
        return cart_item_count();
    }

    protected function checkLogin()
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('auth/login')->with('error', t('msg.login', '請先登入'));
        }
        return true;
    }

    protected function checkAdmin()
    {
        if (!session()->get('is_admin')) {
            return redirect()->to('/')->with('error', '沒有權限訪問');
        }
        return true;
    }

    protected function jsonResponse($data, $code = 200)
    {
        return $this->response->setStatusCode($code)->setJSON($data);
    }

    protected function jsonError($message, $code = 400)
    {
        return $this->jsonResponse(['success' => false, 'message' => $message], $code);
    }

    protected function jsonSuccess($data = [], $message = '')
    {
        return $this->jsonResponse(array_merge(['success' => true, 'message' => $message], $data));
    }
}