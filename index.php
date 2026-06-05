<?php
function minify_html($buffer)
{
    $buffer = str_replace(array("\r", "\n", "\t"), '', $buffer);
    $buffer = preg_replace('/\s+/', ' ', $buffer);
    $buffer = preg_replace('/>\s+</', '><', $buffer);
    return $buffer;
}
ob_start("minify_html");

include 'index.html';

ob_end_flush();
?>