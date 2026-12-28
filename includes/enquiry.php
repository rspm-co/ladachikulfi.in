<?php
defined('CONTACT_FORM') || exit;
ini_set('display_errors', '0');
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, string $message): void
{
    http_response_code($status);
    echo '<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1">
          <title>Enquiry | Ladachi Kulfi</title>
          <main style="max-width:32rem;margin:12vh auto;padding:1rem;font:18px/1.6 system-ui">
          <h1>Ladachi Kulfi</h1><p>', $message, '</p>
          <a href="../', CONTACT_FORM ? 'contact.php' : 'franchise.php', '">Return to form</a></main>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['received'])) {
        if (!CONTACT_FORM) {
            require __DIR__ . '/franchise-thanks.php';
            exit;
        }
        respond(200, 'Thank you! We have received your enquiry.');
    }
    header('Allow: POST, GET');
    respond(405, 'Please use the enquiry form.');
}

$data = [];
$fields = CONTACT_FORM
    ? ['first_name'=>100, 'last_name'=>100, 'email'=>255, 'subject'=>255, 'message'=>5000]
    : ['name'=>150, 'email'=>255, 'mobile'=>20, 'city'=>100, 'message'=>5000];
foreach ($fields as $key=>$limit) {
    $input = $key === 'subject' ? 'Subject' : $key;
    $value = is_string($_POST[$input] ?? null) ? trim($_POST[$input]) : '';
    if (!preg_match('/\A.{1,' . $limit . '}\z/us', $value)) {
        respond(422, "Please go back and check the $key field (maximum $limit characters).");
    }
    $data[$key] = $value;
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
    (!CONTACT_FORM && (!preg_match('/^\+?[0-9 ()-]+$/D', $data['mobile']) ||
    !preg_match('/^[0-9]{7,15}$/D', preg_replace('/\D/', '', $data['mobile']))))) {
    respond(422, 'Please go back and check your email address and mobile number.');
}

try {
    $private = dirname($_SERVER['DOCUMENT_ROOT']) . '/ladachi-db.php';
    $config = is_file($private) ? require $private : [];
    $password = $config['password'] ?? getenv('LADACHI_DB_PASSWORD');
    if (!$password) {
        throw new RuntimeException('Missing database configuration');
    }
    $host = $config['host'] ?? 'localhost';
    $name = 'u263024667_ladachikulfi';
    $db = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $name, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $sql = CONTACT_FORM
        ? 'INSERT INTO contact_enquiries (first_name,last_name,email,subject,message)
           VALUES (:first_name,:last_name,:email,:subject,:message)'
        : 'INSERT INTO franchise_enquiries (name,email,mobile,city,message)
            VALUES (:name,:email,:mobile,:city,:message)';
    try {
        $db->prepare($sql)->execute($data);
    } catch (PDOException $e) {
        if ($e->getCode() !== '42S02') {
            throw $e;
        }
        $db->exec(file_get_contents(__DIR__ . (CONTACT_FORM ? '/../contact.sql' : '/../franchise.sql')));
        $db->prepare($sql)->execute($data);
    }
} catch (Throwable $e) {
    error_log('Enquiry storage failed, code ' . $e->getCode());
    respond(503, 'We could not save your enquiry. Please go back and try again later.');
}
$target = CONTACT_FORM ? 'sendenquiry.php' : 'franchise-enquiry.php';
header("Location: $target?received=1", true, 303);
exit;
