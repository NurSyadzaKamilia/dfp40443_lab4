<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;
$name = trim((string) filter_input(INPUT_POST, 'name'));
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
 'options' => ['min_range' => 1, 'max_range' => 5],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 if (!isValidToken((string) filter_input(INPUT_POST, 'token'))) {
 http_response_code(403);
 exit('Permintaan tidak sah.');
 }
 if ($name === '' || mb_strlen($name) > 50) {
 $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
 }
 if (!is_int($rating)) {
 $errors[] = 'Beri penilaian dari 1 hingga 5.';
 }
 if (!isCorrectCaptcha(trim((string) filter_input(INPUT_POST, 'captcha')))) {
 $errors[] = 'Jawapan CAPTCHA salah.';
 }
 $success = $errors === [];
}
?>