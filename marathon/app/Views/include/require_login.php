<?php
$session = session();
$UID     = $session->get('UID');
$memberName = $session->get('memberName');
$memberKey = $session->get('memberKey');
$roleID  = $session->get('roleID');

if ( ! $UID || ! $memberName || ! $memberKey || (int) $roleID !== 4) {
    header('Location: ' . base_url() . '#login');
    exit;
}

