<?php
session_start();

function e($value) {
  return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function format_rupiah($value) {
  return 'Rp ' . number_format((float)$value, 0, ',', '.');
}

function format_date($date, $long = false) {
  if (!$date) return '-';
  $timestamp = strtotime($date);
  if ($long) {
    $indo = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    return $indo[(int)date('w', $timestamp)] . ', ' . date('j', $timestamp) . ' ' . format_month(date('n', $timestamp));
  }
  return date('d/m/Y', $timestamp);
}

function format_month($month) {
  $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
  return $months[(int)$month] ?? '';
}

function initial($name) {
  $parts = preg_split('/\s+/', trim((string)$name));
  if (!$parts) return '?';
  $initial = mb_strtoupper(mb_substr($parts[0], 0, 1));
  if (count($parts) > 1) $initial .= mb_strtoupper(mb_substr(end($parts), 0, 1));
  return $initial;
}

function status_class($status) {
  $status = strtolower((string)$status);
  if (str_contains($status, 'ambil')) return 'picked';
  if (str_contains($status, 'selesai')) return 'ready';
  return 'process';
}
