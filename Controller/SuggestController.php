<?php

use PHPMailer\PHPMailer\PHPMailer;
require_once BASE_PATH . '/vendor/PHPMailer/src/PHPMailer.php';
require_once BASE_PATH . '/vendor/PHPMailer/src/SMTP.php';
require_once BASE_PATH . '/vendor/PHPMailer/src/Exception.php';

class SuggestController
{
    private FormatService $formatService;

    public function __construct(FormatService $formatService)
    {
        $this->formatService = $formatService;
    }

    public function index()
    {
        $pageTitle = "Suggest a media item";
        $section   = "suggest";

        // Default values (important!)
        $name = $email = $category = $title = $format = $genre = $year = $details = null;
        $error_message = null;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $result = $this->handleForm();

            // Extract returned data
            extract($result);
        }

        // Dropdown data (always loaded)
        $categories = $this->formatService->category_drop_down();
        $formats    = $this->formatService->format_array();
        $genres     = $this->formatService->genres_array();

        require BASE_PATH . '/view/suggest.php';
    }

    private function handleForm(): array
    {
        $data = [
            'name' => null,
            'email' => null,
            'category' => null,
            'title' => null,
            'format' => null,
            'genre' => null,
            'year' => null,
            'details' => null,
            'error_message' => null
        ];

        $data['name']     = trim(filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS));
        $data['email']    = trim(filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL));
        $data['category'] = trim(filter_input(INPUT_POST, "category", FILTER_SANITIZE_SPECIAL_CHARS));
        $data['title']    = trim(filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS));
        $data['format']   = trim(filter_input(INPUT_POST, "format", FILTER_SANITIZE_SPECIAL_CHARS));
        $data['genre']    = trim(filter_input(INPUT_POST, "genre", FILTER_SANITIZE_SPECIAL_CHARS));
        $data['year']     = trim(filter_input(INPUT_POST, "year", FILTER_SANITIZE_NUMBER_INT));
        $data['details']  = trim(filter_input(INPUT_POST, "details", FILTER_SANITIZE_SPECIAL_CHARS));

        // Required fields
        if (empty($data['name']) || empty($data['email']) || empty($data['category']) || empty($data['title'])) {
            $data['error_message'] = "Please fill in the required fields: Name, Email, Category and Title";
            return $data;
        }

        // Honeypot
        if (!empty($_POST['address'])) {
            $data['error_message'] = "Bad form input";
            return $data;
        }

        // Email validation
        if (!PHPMailer::validateAddress($data['email'])) {
            $data['error_message'] = "Invalid email address";
            return $data;
        }

        /* ---------- SEND EMAIL ONLY IF VALID ---------- */

        $email_body  = "Name: {$data['name']}\n";
        $email_body .= "Email: {$data['email']}\n\n";
        $email_body .= "Category: {$data['category']}\n";
        $email_body .= "Title: {$data['title']}\n";
        $email_body .= "Format: {$data['format']}\n";
        $email_body .= "Genre: {$data['genre']}\n";
        $email_body .= "Year: {$data['year']}\n";
        $email_body .= "Details:\n{$data['details']}\n";

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->Port       = 465;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->SMTPAuth   = true;
        $mail->Username   = 'amaramay268@gmail.com';
        $mail->Password   = 'vabsgtffgwewowwu';

        $mail->setFrom('amaramay268@gmail.com', 'Media Library');
        $mail->addReplyTo($data['email'], $data['name']);
        $mail->addAddress('amaramay268@gmail.com');

        $mail->Subject = 'Library Suggestion from: ' . $data['name'];
        $mail->Body    = $email_body;

        if ($mail->send()) {
            header("Location: index.php?page=suggest&status=thanks");
            exit;
        }

        $data['error_message'] = 'Mailer Error: ' . $mail->ErrorInfo;
        return $data;
    }

}
