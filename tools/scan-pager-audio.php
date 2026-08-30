<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\ModuleRegistry;
use App\Core\Scheduler;

if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI access only.\n"); }
require dirname(__DIR__) . '/app/bootstrap.php';
if (!Config::installed()) { fwrite(STDERR, "Application is not installed.\n"); exit(1); }
ModuleRegistry::boot();
$module = ModuleRegistry::get('pager-audio');
if (!$module || !$module['enabled']) { fwrite(STDERR, "Pager Audio plugin is not enabled.\n"); exit(1); }
$result = Scheduler::run('pager_audio_scan', 'cron', null);
echo json_encode($result, JSON_UNESCAPED_SLASHES) . "\n";
exit($result['status'] === 'success' ? 0 : ($result['status'] === 'busy' ? 3 : 2));
