<?php

$html = file_get_contents(__DIR__ . '/rendered.html');

$dom = new \DOMDocument();
@$dom->loadHTML($html);

$body = $dom->getElementsByTagName('body')->item(0);

$count = 0;
foreach ($body->childNodes as $idx => $child) {
    if ($child->nodeType == XML_ELEMENT_NODE) {
        if ($child->nodeName === 'script') continue;
        $count++;
        echo "Root Element: <" . $child->nodeName . ">\n";
    }
}
echo "FINAL ROOT ELEMENT COUNT: " . $count . "\n";
if ($count === 1) {
    echo "SUCCESS: EXACTLY ONE ROOT ELEMENT DETECTED!\n";
} else {
    echo "FAILURE: MULTIPLE ROOT ELEMENTS STILL DETECTED!\n";
}
