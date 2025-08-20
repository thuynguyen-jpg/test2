<?php
error_reporting(0);   // hide warnings/errors
ini_set('display_errors', 0);

$bgPath  = __DIR__ . "/img/sign.jpg";  // background image
$charDir = __DIR__ . "/chars/";        // folder of character PNGs

// Load background
$bg = imagecreatefromjpeg($bgPath);
$W  = imagesx($bg);
$H  = imagesy($bg);

// Define Y positions for each of 4 text lines (tweak these for your template!)
$lineY = [384, 411, 438, 466];
$letterSpacing = 40;   // horizontal advance per character

// Supported special character filenames
$charMap = [
    "?" => "questionmark.png",
    "!" => "exclamationmark.png",
    "." => "period.png",
    "," => "comma.png",
    "-" => "dash.png",
    "+" => "plus.png",
    "=" => "equal.png",
    "/" => "slash.png",
    "\\"=> "backslash.png",
    ":" => "colon.png",
    ";" => "semicolon.png",
    "'" => "apostrophe.png",
    "(" => "openparentheses.png",
    ")" => "closeparentheses.png",
    "&" => "ampersand.png",
    "@" => "at.png",
    "#" => "hashtag.png",
    "%" => "percent.png",
    "*" => "asterisk.png",
    "^" => "circumflex.png",
    "$" => "dollar.png",
    "<" => "lessthan.png",
    ">" => "greaterthan.png",
    "€" => "euro.png",
    "£" => "pound.png",
    " " => null // space = skip
];

// Draw up to 4 lines
for ($i=1; $i<=4; $i++) {
    $line = isset($_GET["l$i"]) ? strtoupper($_GET["l$i"]) : "";
    $chars = preg_split('//u', $line, -1, PREG_SPLIT_NO_EMPTY);

    // --- 1) Measure total width of this line ---
    $totalWidth = 0;
    foreach ($chars as $ch) {
        if (preg_match('/[A-Z0-9]/', $ch)) {
            $filename = $ch . ".png";
        } else {
            $filename = $charMap[$ch] ?? null;
        }
        if ($filename && file_exists($charDir.$filename)) {
            $tile = imagecreatefrompng($charDir.$filename);
            $w = imagesx($tile);
            imagedestroy($tile);
            $totalWidth += $w + $letterSpacing;
        } else {
            $totalWidth += $letterSpacing; // for spaces or missing
        }
    }
    if ($totalWidth > 0) {
        $totalWidth -= $letterSpacing; // remove trailing extra spacing
    }

    // --- 2) Compute starting X to center ---
    $x = ($W - $totalWidth) / 2;

    // --- 3) Draw characters ---
    foreach ($chars as $ch) {
        if (preg_match('/[A-Z0-9]/', $ch)) {
            $filename = $ch . ".png";
        } else {
            $filename = $charMap[$ch] ?? null;
        }

        if ($filename && file_exists($charDir.$filename)) {
            $tile = imagecreatefrompng($charDir.$filename);
            imagealphablending($tile, true);
            imagesavealpha($tile, true);
            $w = imagesx($tile);
            $h = imagesy($tile);
            imagecopy($bg, $tile, $x, $lineY[$i-1], 0, 0, $w, $h);
            $x += $w + $letterSpacing;
            imagedestroy($tile);
        } else {
            $x += $letterSpacing; // space or unsupported
        }
    }
}

// Output final PNG
header("Content-Type: image/png");
imagepng($bg);
imagedestroy($bg);
