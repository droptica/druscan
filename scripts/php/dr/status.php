<?php
// Replacement for "drush core:status" on sites with Drush 15+.
// Run by: scripts/lib/drush_dr.sh.
// Input: $druscan_options, one option per line. Supported: --field=NAME, --fields=NAME.
// Output: value of one field as text, or JSON with the fields that the report uses.
// The database password is left out on purpose.

$connection = \Drupal::database();
$database = $connection->getConnectionOptions();
$theme = \Drupal::config('system.theme');
$config_sync = \Drupal\Core\Site\Settings::get('config_sync_directory');

$status = [
  'drupal-version' => \Drupal::VERSION,
  'uri' => getenv('DDEV_PRIMARY_URL') ?: \Drupal::request()->getSchemeAndHttpHost(),
  'db-driver' => $database['driver'] ?? $connection->driver(),
  'db-hostname' => $database['host'] ?? NULL,
  'db-port' => $database['port'] ?? NULL,
  'db-username' => $database['username'] ?? NULL,
  'db-name' => $database['database'] ?? NULL,
  'db-status' => 'Connected',
  'bootstrap' => 'Successful',
  'theme' => $theme->get('default'),
  'admin-theme' => $theme->get('admin'),
  'php-bin' => PHP_BINARY,
  'php-os' => PHP_OS,
  'php-version' => PHP_VERSION,
  'drush-version' => \Composer\InstalledVersions::getPrettyVersion('drush/drush'),
  'install-profile' => \Drupal::installProfile(),
  'root' => \Drupal::root(),
  'site' => \Drupal::getContainer()->getParameter('site.path'),
  'files' => \Drupal\Core\StreamWrapper\PublicStream::basePath(),
  'temp' => \Drupal::service('file_system')->getTempDirectory(),
  'config-sync' => $config_sync,
  'config' => $config_sync,
];

if (preg_match('/^--fields?=(.+)$/m', $druscan_options, $match)) {
  echo $status[$match[1]] ?? '';
}
else {
  echo json_encode($status);
}
