<?php

class ContactController {
    public function index(): void {
        requireLogin();
        require ROOT . '/views/contacts/index.php';
    }
}