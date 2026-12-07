<?php
  // Are we accessed via HTTPS?
  $g['protocol'] = 'http://';
  if (isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) == 'on') {
    $g['protocol'] = 'https://';
  }

  // now redirect to the login page
  $dir = dirname($_SERVER['PHP_SELF']);
  if (substr($dir, -1) != '/') { // no trailing slash
    $dir .= '/';
  }

  header('Location: ' . $g['protocol'] . $_SERVER['HTTP_HOST'] . $dir .
                        '?mode=6');
  exit;
?>