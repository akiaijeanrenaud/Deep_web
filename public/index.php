<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
)->send();

// Monitoring de performance en mode debug
if (env('APP_DEBUG', false)) {
    $end_time = microtime(true);
    $execution_time = round(($end_time - LARAVEL_START) * 1000, 2); // en ms
    $peak_memory = round(memory_get_peak_usage(true) / 1024 / 1024, 2); // en MB
    
    // Log des performances
    error_log("PERF: {$execution_time}ms | Memory: {$peak_memory}MB | Queries: " . (isset($GLOBALS['laravel_queries']) ? count($GLOBALS['laravel_queries']) : 'N/A'));
    
    // Affichage discret en bas de page
    if (strpos($response->headers->get('content-type'), 'text/html') !== false) {
        $content = $response->getContent();
        $debug_bar = "
        <div id='debug-bar' style='position:fixed;bottom:0;right:0;background:rgba(0,0,0,0.9);color:#fff;padding:8px 12px;font-size:11px;z-index:9999;font-family:monospace;'>
            ⚡ {$execution_time}ms | 💾 {$peak_memory}MB
        </div>
        <script>
            setTimeout(function() {
                var bar = document.getElementById('debug-bar');
                if (bar) {
                    bar.style.transition = 'opacity 0.3s';
                    setTimeout(() => bar.style.opacity = '0.3', 2000);
                }
            }, 1000);
        </script>";
        $response->setContent(str_replace('</body>', $debug_bar . '</body>', $content));
    }
}

$kernel->terminate($request, $response);
