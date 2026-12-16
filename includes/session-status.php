<?php
session_start();

// Kirim respons dalam bentuk JSON dan jangan di-cache browser
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

// Kembalikan status login (true kalau user sudah login)
echo json_encode(['loggedIn' => isset($_SESSION['user_id'])]);