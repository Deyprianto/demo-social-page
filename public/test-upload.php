<?php
$uploadDir = __DIR__ . '/uploads/';

echo "<h2>Upload Directory Test</h2>";

// Check if directory exists
if (is_dir($uploadDir)) {
    echo "✅ Directory exists at: " . $uploadDir . "<br><br>";
} else {
    echo "❌ Directory NOT found!<br><br>";
    exit;
}

// Check if writable
if (is_writable($uploadDir)) {
    echo "✅ Directory is writable!<br><br>";
} else {
    echo "❌ Directory is NOT writable!<br>";
    echo "Please set write permissions on the uploads folder.<br><br>";
    exit;
}

// Try to create a test file
$testFile = $uploadDir . 'test_' . time() . '.txt';
$testContent = 'Test upload at ' . date('Y-m-d H:i:s');

if (file_put_contents($testFile, $testContent)) {
    echo "✅ Successfully created test file: " . basename($testFile) . "<br><br>";
    
    // Try to read it back
    if (file_exists($testFile)) {
        echo "✅ File can be read back!<br><br>";
        
        // Clean up
        unlink($testFile);
        echo "✅ Test file deleted. Everything works!<br><br>";
        
        echo "<strong style='color: green;'>🎉 Your uploads folder is ready to use!</strong>";
    }
} else {
    echo "❌ Failed to create test file!<br>";
    echo "Error: " . error_get_last()['message'] . "<br><br>";
}
?>
