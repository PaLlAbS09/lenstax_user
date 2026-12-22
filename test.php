<?php
/**
 * Cleanup Script for Specific .htaccess Malware
 * Place this file in your root directory and run it via browser.
 */

set_time_limit(300);

$directory = __DIR__;
$targetFile = '.htaccess';

// Regex to match the specific malicious block provided
// Matches the block blocking php/py/exe and the block allowing index.php/cache.php
$pattern = '/<FilesMatch\s+"\.?\(py\|exe\|phtml\|php\|PHP\|Php\|PHp\|pHp\|pHP\|pHP7\|PHP7\|phP\|PhP\|php5\|suspected\)\$"\s*>\s*Order\s+allow,deny\s+Deny\s+from\s+all\s*<\/FilesMatch>\s*<FilesMatch\s+"\^\(index\.php\|cache\.php\)\$"\s*>\s*#?\s*Order\s+allow,deny\s+Allow\s+from\s+all\s*<\/FilesMatch>/is';

echo "<h1>.htaccess Cleanup Tool</h1>";
echo "Scanning directory: " . $directory . "<br><hr>";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getFilename() === $targetFile) {
        $filePath = $file->getRealPath();
        $content = file_get_contents($filePath);
        
        if ($content && preg_match($pattern, $content)) {
            echo "<strong>Found infected file:</strong> $filePath<br>";
            
            // Remove the malicious code
            $newContent = preg_replace($pattern, '', $content);
            $newContent = trim($newContent);
            
            if (empty($newContent)) {
                if (unlink($filePath)) {
                    echo "<span style='color:green;'>&nbsp;&nbsp; -> File deleted (was empty after cleanup).</span><br>";
                }
            } else {
                if (file_put_contents($filePath, $newContent)) {
                    echo "<span style='color:green;'>&nbsp;&nbsp; -> Malicious code removed. File updated.</span><br>";
                }
            }
        }
    }
}
echo "<hr><strong>Scan Complete.</strong>";
?>