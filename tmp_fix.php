<?php
$content = file_get_contents('resources/views/admin/users.blade.php');

// Find the start of the old table and end of it.
$start = strpos($content, '    <!-- Users Table -->');
$end = strpos($content, '<!-- Users Table Container -->');

if ($start !== false && $end !== false) {
    // We want to keep from 0 to $start, and from $end to the end.
    $newContent = substr($content, 0, $start) . substr($content, $end);
    
    // Also remove the `>>>>>>> Stashed changes`
    $newContent = str_replace(">>>>>>> Stashed changes\n", "", $newContent);
    $newContent = str_replace(">>>>>>> Stashed changes\r\n", "", $newContent);
    
    file_put_contents('resources/views/admin/users.blade.php', $newContent);
    echo "Fixed!";
} else {
    echo "Could not find markers.";
}
