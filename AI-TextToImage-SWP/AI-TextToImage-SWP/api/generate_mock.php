<?php
header('Content-Type: application/json');

echo json_encode([
    "success" => true,
    "message" => "Mock image generated successfully.",
    "image_url" => "https://images.unsplash.com/photo-1518709268805-4e9042af2176?auto=format&fit=crop&w=1000&q=80"
]);
?>
