<?
  $g['config']['root_directory'] = getcwd().'/'; // trailing slash!
  $g['config']['root_include_directory'] = '/usr/local/scripts/guestbook/include/'; // trailing slash!

  require_once($g['config']['root_include_directory'].'index.php');
?>