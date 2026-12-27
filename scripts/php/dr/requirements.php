<?php
// Replacement for "drush core:requirements" on sites with Drush 15+.
// Run by: scripts/lib/drush_dr.sh.
// Input: $druscan_options, one option per line. Supported: --severity=NUMBER (minimum severity).
// Output: text, one requirement per line: "title | severity | summary".

$minimum = preg_match('/^--severity=(-?\d+)$/m', $druscan_options, $match) ? (int) $match[1] : -1;
$labels = [-1 => 'Info', 0 => 'OK', 1 => 'Warning', 2 => 'Error'];

$text = function ($value) {
  if (is_array($value)) {
    $value = \Drupal::service('renderer')->renderInIsolation($value);
  }
  return trim(preg_replace('/\s+/', ' ', strip_tags((string) $value)));
};

foreach (\Drupal::service('system.manager')->listRequirements() as $requirement) {
  $severity = $requirement['severity'] ?? -1;
  $severity = is_object($severity) ? $severity->value : (int) $severity;
  if ($severity >= $minimum) {
    echo $text($requirement['title'] ?? '') . ' | ' . ($labels[$severity] ?? $severity) . ' | ' . $text($requirement['value'] ?? '') . "\n";
  }
}
