<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$projects = App\Models\Project::all();

foreach ($projects as $project) {
    $color = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
    $svg = '<svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="60" height="60" fill="' . $color . '"/></svg>';
    $project->update(['image_path' => 'data:image/svg+xml;base64,' . base64_encode($svg)]);
}

echo "Images updated.\n";
