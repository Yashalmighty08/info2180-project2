<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
$filter = get_str('filter');
$sql = 'SELECT id, title, firstname, lastname, email, company, type FROM contacts';
$params = [];
if ($filter === 'sales') {
    $sql .= ' WHERE type = :type';
    $params[':type'] = 'Sales Lead';
} elseif ($filter === 'support') {
    $sql .= ' WHERE type = :type';
    $params[':type'] = 'Support';
} elseif ($filter === 'mine') {
    $sql .= ' WHERE assigned_to = :me';
    $params[':me'] = current_user()['id'];
}
$sql .= ' ORDER BY created_at DESC, id DESC';

$stmt = db()->prepare($sql);
$stmt->execute($params);
json_ok('OK', ['contacts' => $stmt->fetchAll()]);
?>
