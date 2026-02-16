<?php
/**
 * PageController - Các trang tĩnh: giới thiệu, điều khoản,...
 */

require_once ROOT_PATH . '/core/Controller.php';

class PageController extends Controller
{
    public function about(): void
    {
        $this->view('page.about', [
            'user' => $this->user,
        ]);
    }

    public function terms(): void
    {
        $this->view('page.terms', [
            'user' => $this->user,
        ]);
    }
}

