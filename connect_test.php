<?php
header('Content-Type: text/plain');
$tests = [
  ['host'=>'smtp.gmail.com','port'=>587,'label'=>'Gmail TLS 587'],
  ['host'=>'smtp.gmail.com','port'=>465,'label'=>'Gmail SSL 465'],
];
foreach ($tests as $t) {
  $errno = 0; $errstr = '';
  echo "Testing {$t['label']} ({$t['host']}:{$t['port']})...\n";
  $fp = @fsockopen($t['host'], $t['port'], $errno, $errstr, 10);
  if ($fp) { echo "OK: socket opened\n\n"; fclose($fp); }
  else { echo "FAIL: errno=$errno err=$errstr\n\n"; }
}
