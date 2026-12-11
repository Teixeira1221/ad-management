<?php
$logPath = 'C:\\Users\\Aluno\\.gemini\\antigravity\\brain\\b94e75c0-0faa-4810-8c4a-5b94cd86e6f3\\.system_generated\\logs\\transcript.jsonl';
if (!file_exists($logPath)) {
    echo "Log file does not exist.\n";
    exit(1);
}

$lines = file($logPath);
$found = 0;
foreach ($lines as $line) {
    $data = json_decode($line, true);
    if (isset($data['content']) && (str_contains(strtolower($data['content']), 'superadmin') || str_contains(strtolower($data['content']), 'super_admin'))) {
        echo "Source: " . ($data['source'] ?? 'unknown') . "\n";
        echo "Type: " . ($data['type'] ?? 'unknown') . "\n";
        echo "Content: " . $data['content'] . "\n";
        echo "--------------------------------------------------\n";
        $found++;
    }
}
echo "Total occurrences found: $found\n";
