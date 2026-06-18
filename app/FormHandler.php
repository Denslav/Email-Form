<?php

class FormHandler
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function handle(array $postData, string $sessionToken): array
    {
        $errors = [];

        $old = [
            'name' => $this->cleanText((string) ($postData['name'] ?? '')),
            'email' => $this->cleanEmail((string) ($postData['email'] ?? '')),
            'message' => $this->cleanText((string) ($postData['message'] ?? '')),
        ];

        $csrfToken = (string) ($postData['csrf_token'] ?? '');

        if (!hash_equals($sessionToken, $csrfToken)) {
            $errors['form'] = 'Помилка безпеки. Оновіть сторінку та спробуйте ще раз.';
        }

        if ($old['email'] === '') {
            $errors['email'] = 'Поле Email є обов’язковим для заповнення.';
        } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Вкажіть коректний Email.';
        }

        if (mb_strlen($old['name']) > 100) {
            $errors['name'] = 'Ім’я не повинно бути довшим за 100 символів.';
        }

        if (mb_strlen($old['message']) > 2000) {
            $errors['message'] = 'Повідомлення не повинно бути довшим за 2000 символів.';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors,
                'old' => $old,
            ];
        }

        $isSent = $this->sendEmail($old);

        if (!$isSent) {
            return [
                'success' => false,
                'errors' => [
                    'form' => 'Не вдалося відправити форму. Перевірте налаштування пошти на сервері.',
                ],
                'old' => $old,
            ];
        }

        return [
            'success' => true,
            'errors' => [],
            'old' => [],
        ];
    }

    private function sendEmail(array $data): bool
    {
        $body = "Дані, введені у форму:\n\n";
        $body .= "Ім’я: " . ($data['name'] !== '' ? $data['name'] : 'Не вказано') . "\n";
        $body .= "Email: " . $data['email'] . "\n";
        $body .= "Повідомлення: " . ($data['message'] !== '' ? $data['message'] : 'Не вказано') . "\n";

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . $this->encodeHeader($this->config['from_name']) . ' <' . $this->config['from_email'] . '>',
            'Reply-To: ' . $data['email'],
            'X-Mailer: PHP/' . phpversion(),
        ];

        return mail(
            $this->config['mail_to'],
            $this->encodeHeader($this->config['mail_subject']),
            $body,
            implode("\r\n", $headers)
        );
    }

    private function cleanText(string $value): string
    {
        return trim($value);
    }

    private function cleanEmail(string $value): string
    {
        return str_replace(["\r", "\n"], '', trim($value));
    }

    private function encodeHeader(string $value): string
    {
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }
}