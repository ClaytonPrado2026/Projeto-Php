<?php
session_start();
requireValidSession();

loadModel('WorkingHours');

$date = (new DateTime())->getTimestamp();
setlocale(LC_ALL, 'pt_BR.utf-8');
$today = strftime('%d de %B de %Y', $date);

loadTemplateView('day_records', ['today' => $today]);