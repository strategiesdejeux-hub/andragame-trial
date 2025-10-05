<?php
$machine = $_GET['machine'];
$ts = $_GET['ts'];
$hash = $_GET['hash'];
$expected_hash = substr(hash('sha256', $machine . $ts), 0, 8);
if ($hash !== $expected_hash || strtotime('-24 hours') > strtotime($ts)) {
    echo "expired";
} else {
    echo "ok|" . $hash;
}
?>
