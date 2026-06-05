<?php
$logFile = 'C:/Users/B&/.gemini/antigravity/brain/73b058b9-7546-4845-99a2-a48fa4bb7860/.system_generated/logs/transcript.jsonl';
if (!file_exists($logFile)) {
    echo "Log file not found.\n";
    exit;
}

$lines = file($logFile);
for ($i = 0; $i < min(20, count($lines)); $i++) {
    $data = json_decode($lines[$i], true);
    echo "Step $i (source: {$data['source']}, type: {$data['type']}):\n";
    if (isset($data['content'])) {
        echo substr($data['content'], 0, 500) . "\n";
    }
    echo "----------------------------------------\n";
}
