<?php
// Replacement for "drush pm:list --format=json" on sites with Drush 15+.
// Run by: scripts/lib/drush_dr.sh.
// Input: $druscan_options, one option per line. Supported: --type, --status (comma-separated).
// Output: JSON with the same keys and fields as Drush 13.

$filters = ['type' => 'module,theme', 'status' => 'enabled,disabled'];
foreach (explode("\n", $druscan_options) as $option) {
  if (preg_match('/^--(type|status)=(.+)$/', $option, $match)) {
    $filters[$match[1]] = strtolower($match[2]);
  }
}
$types = explode(',', $filters['type']);
$statuses = explode(',', $filters['status']);

$extensions = array_merge(
  \Drupal::service('extension.list.module')->reset()->getList(),
  \Drupal::service('extension.list.theme')->reset()->getList()
);

$rows = [];
foreach ($extensions as $name => $extension) {
  // Skip test modules and themes, like Drush does.
  if (strpos($extension->getPath(), 'tests')) {
    continue;
  }
  $status = $extension->status == 1 ? 'enabled' : 'disabled';
  if (!in_array($extension->getType(), $types) || !in_array($status, $statuses)) {
    continue;
  }
  $rows[$name] = [
    'package' => (string) ($extension->info['package'] ?? ''),
    'project' => $extension->info['project'] ?? '',
    'display_name' => $extension->info['name'] . ' (' . $name . ')',
    'name' => $name,
    'type' => $extension->getType(),
    'path' => $extension->getPath(),
    'status' => ucfirst($status),
    'version' => $extension->info['version'] ?? NULL,
  ];
}

echo json_encode((object) $rows);
