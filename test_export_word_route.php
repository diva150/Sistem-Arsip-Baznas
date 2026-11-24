<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('is_active', true)->first();
if (!$user) {
    echo "No active user found\n";
    exit(0);
}
echo "Testing with user: {$user->username} (role: {$user->role})\n";

$row = \App\Models\ArsipPendistribusian::first();
if ($row) {
    echo "Testing exportWord for pendistribusian ID: {$row->id} ({$row->nomor_arsip})\n";
    $request = \Illuminate\Http\Request::create('/arsip-spj/pendistribusian/' . $row->id . '/export-word', 'GET');
    $request->setUserResolver(fn() => $user);

    $ctrl = new \App\Http\Controllers\Bidang2\ArsipSpjController();
    try {
        $response = $ctrl->exportWord($request, 'pendistribusian', $row->id);
        echo "Response class: " . get_class($response) . "\n";
        echo "Status code: " . $response->getStatusCode() . "\n";
        echo "Content-Type: " . $response->headers->get('Content-Type') . "\n";
        echo "Content-Disposition: " . $response->headers->get('Content-Disposition') . "\n";

        $file = $response->getFile();
        if ($file && file_exists($file->getPathname())) {
            echo "Generated file exists: " . $file->getPathname() . " (" . filesize($file->getPathname()) . " bytes)\n";

            $zip = new ZipArchive();
            if ($zip->open($file->getPathname()) === true) {
                echo "Zip verified valid with " . $zip->numFiles . " entries.\n";
                $zip->close();
            }
        }
    } catch (\Throwable $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "No pendistribusian record found\n";
}
