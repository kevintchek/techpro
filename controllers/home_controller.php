<?php
// controllers/home_controller.php
require_once __DIR__ . '/../models/models.php';
require_once __DIR__ . '/../includes/session.php';

function home_index() {
    include VIEWS_PATH . '/home.php';
}
