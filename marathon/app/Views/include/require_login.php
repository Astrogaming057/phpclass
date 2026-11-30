<?php
$session = session();
$UID     = $session->get('UID');
$memberName = $session->get('memberName');
$memberKey = $session->get('memberKey');
$roleID  = $session->get('roleID');
$memberID = $session->get('memberID');
if ( ! $UID || ! $memberName || ! $memberKey || ! $memberID || (int) $roleID !== 4) {
    header('Location: ' . base_url() . '#login');
    exit;
}

