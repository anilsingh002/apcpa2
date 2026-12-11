<?php
declare(strict_types=1);

/**
 * Local PHP handler for the Contact Form 7 frontend form (form ID 1135).
 * Supports both Contact Form 7 AJAX JSON requests (?route=contact-form-7/v1/...)
 * and standard HTML POST submissions with redirect fallback.
 */

const FORM_ID = 1135;
const UNIT_TAG = 'wpcf7-f1135-p34-o1';
const ALLOWED_SOURCES = ['Referral', 'Google', 'Linkedin', 'Other'];
const DATA_DIR = __DIR__ . DIRECTORY_SEPARATOR . 'data';
const SUBMISSIONS_FILE = DATA_DIR . DIRECTORY_SEPARATOR . 'submissions.json';

function send_json(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function get_swv_schema(): array
{
    return [
        'version' => 'SWV Core 2026-09-20',
        'locale' => 'en_GB',
        'rules' => [
            ['rule' => 'required', 'field' => 'checkbox-313', 'error' => 'Please fill out this field.'],
            ['rule' => 'required', 'field' => 'text-67', 'error' => 'Please fill out this field.'],
            ['rule' => 'maxlength', 'field' => 'text-67', 'error' => 'This field has a too long input.', 'threshold' => '400'],
            ['rule' => 'required', 'field' => 'email-37', 'error' => 'Please fill out this field.'],
            ['rule' => 'email', 'field' => 'email-37', 'error' => 'Please enter a valid email address.'],
            ['rule' => 'maxlength', 'field' => 'email-37', 'error' => 'This field has a too long input.', 'threshold' => '400'],
            ['rule' => 'required', 'field' => 'tel-908', 'error' => 'Please fill out this field.'],
            ['rule' => 'tel', 'field' => 'tel-908', 'error' => 'Please enter a valid telephone number.'],
            ['rule' => 'maxlength', 'field' => 'tel-908', 'error' => 'This field has a too long input.', 'threshold' => '400'],
            ['rule' => 'maxlength', 'field' => 'textarea-902', 'error' => 'This field has a too long input.', 'threshold' => '2000'],
            ['rule' => 'enum', 'field' => 'checkbox-313', 'error' => 'Undefined value was submitted through this field.', 'accept' => ALLOWED_SOURCES],
        ],
    ];
}

function validate_submission(array $post): array
{
    $name = trim((string)($post['text-67'] ?? ''));
    $email = trim((string)($post['email-37'] ?? ''));
    $phone = trim((string)($post['tel-908'] ?? ''));
    $rawSources = $post['checkbox-313'] ?? [];
    $services = trim((string)($post['textarea-902'] ?? ''));

    if (!is_array($rawSources)) {
        $rawSources = $rawSources !== '' ? [(string)$rawSources] : [];
    }
    $sources = array_values(array_filter(array_map(static fn($v): string => trim((string)$v), $rawSources)));

    $invalid = [];

    if ($name === '') {
        $invalid[] = [
            'field' => 'text-67',
            'message' => 'Please fill out this field.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-text-67',
        ];
    } elseif (mb_strlen($name) > 400) {
        $invalid[] = [
            'field' => 'text-67',
            'message' => 'This field has a too long input.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-text-67',
        ];
    }

    if ($email === '') {
        $invalid[] = [
            'field' => 'email-37',
            'message' => 'Please fill out this field.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-email-37',
        ];
    } elseif (mb_strlen($email) > 400) {
        $invalid[] = [
            'field' => 'email-37',
            'message' => 'This field has a too long input.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-email-37',
        ];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $invalid[] = [
            'field' => 'email-37',
            'message' => 'Please enter a valid email address.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-email-37',
        ];
    }

    if ($phone === '') {
        $invalid[] = [
            'field' => 'tel-908',
            'message' => 'Please fill out this field.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-tel-908',
        ];
    } elseif (mb_strlen($phone) > 400) {
        $invalid[] = [
            'field' => 'tel-908',
            'message' => 'This field has a too long input.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-tel-908',
        ];
    } elseif (!preg_match('/^[+]?[0-9\s().-]{7,25}$/', $phone)) {
        $invalid[] = [
            'field' => 'tel-908',
            'message' => 'Please enter a valid telephone number.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-tel-908',
        ];
    }

    if (count($sources) === 0) {
        $invalid[] = [
            'field' => 'checkbox-313',
            'message' => 'Please fill out this field.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-checkbox-313',
        ];
    } else {
        foreach ($sources as $src) {
            if (!in_array($src, ALLOWED_SOURCES, true)) {
                $invalid[] = [
                    'field' => 'checkbox-313',
                    'message' => 'Undefined value was submitted through this field.',
                    'idref' => null,
                    'error_id' => UNIT_TAG . '-ve-checkbox-313',
                ];
                break;
            }
        }
    }

    if (mb_strlen($services) > 2000) {
        $invalid[] = [
            'field' => 'textarea-902',
            'message' => 'This field has a too long input.',
            'idref' => null,
            'error_id' => UNIT_TAG . '-ve-textarea-902',
        ];
    }

    return [
        'invalid' => $invalid,
        'data' => [
            'id' => bin2hex(random_bytes(8)),
            'submitted_at' => gmdate('c'),
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'sources' => $sources,
            'services' => $services,
        ],
    ];
}

function save_submission(array $record): bool
{
    if (!is_dir(DATA_DIR) && !mkdir(DATA_DIR, 0750, true) && !is_dir(DATA_DIR)) {
        return false;
    }

    $htaccessPath = DATA_DIR . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccessPath)) {
        @file_put_contents($htaccessPath, "Require all denied\nDeny from all\n");
    }

    $fp = @fopen(SUBMISSIONS_FILE, 'c+');
    if ($fp === false) {
        return false;
    }

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    $contents = stream_get_contents($fp);
    $existing = [];
    if (is_string($contents) && trim($contents) !== '') {
        $decoded = json_decode($contents, true);
        if (is_array($decoded)) {
            $existing = $decoded;
        }
    }

    $existing[] = $record;
    ftruncate($fp, 0);
    rewind($fp);
    $written = fwrite($fp, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n");
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $written !== false;
}

$route = (string)($_GET['route'] ?? '');
$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));

// Contact Form 7 REST route emulation
if ($route !== '') {
    if (preg_match('#^/?contact-form-7/v1/contact-forms/\d+/feedback/schema$#', $route) && $method === 'GET') {
        send_json(get_swv_schema());
    }

    if (preg_match('#^/?contact-form-7/v1/contact-forms/\d+/refill$#', $route) && $method === 'GET') {
        send_json([
            'captcha' => (object)[],
            'quiz' => (object)[],
        ]);
    }

    if (preg_match('#^/?contact-form-7/v1/contact-forms/\d+/feedback$#', $route) && $method === 'POST') {
        $result = validate_submission($_POST);
        if (count($result['invalid']) > 0) {
            send_json([
                'contact_form_id' => FORM_ID,
                'status' => 'validation_failed',
                'message' => 'One or more fields have an error. Please check and try again.',
                'invalid_fields' => $result['invalid'],
                'posted_data_hash' => '',
                'into' => '#' . UNIT_TAG,
            ]);
        }

        $saved = save_submission($result['data']);
        if (!$saved) {
            send_json([
                'contact_form_id' => FORM_ID,
                'status' => 'mail_failed',
                'message' => 'There was an error saving your message locally. Please try again later.',
                'posted_data_hash' => '',
                'into' => '#' . UNIT_TAG,
            ]);
        }

        $hash = hash('sha256', json_encode($result['data']));
        send_json([
            'contact_form_id' => FORM_ID,
            'status' => 'mail_sent',
            'message' => 'Thank you for your message. It has been recorded locally.',
            'posted_data_hash' => substr($hash, 0, 32),
            'into' => '#' . UNIT_TAG,
        ]);
    }

    send_json(['code' => 'not_found', 'message' => 'Endpoint not found.'], 404);
}

// Standard non-JS HTML POST fallback
if ($method === 'POST') {
    $result = validate_submission($_POST);
    if (count($result['invalid']) > 0) {
        header('Location: index.php?form_status=invalid#' . UNIT_TAG);
        exit;
    }

    $saved = save_submission($result['data']);
    $status = $saved ? 'sent' : 'failed';
    header('Location: index.php?form_status=' . $status . '#' . UNIT_TAG);
    exit;
}

header('Location: index.php');
exit;
