<?php
session_start();

$siteName = "Promptora AI";
$tagline = "AI Text-to-Image Generator";

$documentRoot = realpath($_SERVER['DOCUMENT_ROOT']);
$appRoot = realpath(__DIR__ . '/..');
$baseUrl = str_replace('\\', '/', str_replace($documentRoot, '', $appRoot));
$baseUrl = rtrim($baseUrl, '/\\');
if ($baseUrl === '/' || $baseUrl === '\\') {
    $baseUrl = '';
}

function url($path = '') {
    global $baseUrl;
    $prefix = $baseUrl ? $baseUrl . '/' : '/';
    return $prefix . ltrim($path, '/');
}

function activePage($page) {
    return basename($_SERVER['PHP_SELF']) === $page ? 'active' : '';
}

function fakeGeneratedImages() {
    return [
        [
            "title" => "Cyberpunk Cairo",
            "prompt" => "A futuristic Cairo skyline at night with neon lights and flying vehicles",
            "style" => "Realistic",
            "image" => "https://images.unsplash.com/photo-1519608487953-e999c86e7455?auto=format&fit=crop&w=900&q=80"
        ],
        [
            "title" => "Dream Forest",
            "prompt" => "A magical forest with glowing flowers and fantasy creatures",
            "style" => "Creative",
            "image" => "https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=900&q=80"
        ],
        [
            "title" => "Robot Artist",
            "prompt" => "A cute robot painting a colorful galaxy on canvas",
            "style" => "Cartoon",
            "image" => "https://images.unsplash.com/photo-1518709268805-4e9042af2176?auto=format&fit=crop&w=900&q=80"
        ],
        [
            "title" => "Ocean Castle",
            "prompt" => "A glass castle floating above a calm blue ocean",
            "style" => "Fantasy",
            "image" => "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80"
        ],
        [
            "title" => "AI Workspace",
            "prompt" => "A modern AI design workspace with holographic screens",
            "style" => "Realistic",
            "image" => "https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=900&q=80"
        ],
        [
            "title" => "Galaxy Cat",
            "prompt" => "A cat made of stars sitting on the moon",
            "style" => "Creative",
            "image" => "https://images.unsplash.com/photo-1533738363-b7f9aef128ce?auto=format&fit=crop&w=900&q=80"
        ]
    ];
}
?>
