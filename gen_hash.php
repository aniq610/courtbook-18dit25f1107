<?php
$accounts = [
    ['Ali Bin Abu', 'ali@courtbook.local', 'CourtPass#1'],
    ['Siti Aminah', 'siti@courtbook.local', 'CourtPass#2'],
    ['Danish Hakim', 'danish@courtbook.local', 'CourtPass#3'],
];

foreach ($accounts as [$name, $email, $pass]) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    echo htmlspecialchars($email) . ' | ' . $pass . ' => ' . $hash . "<br>\n";
}