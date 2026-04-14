<?php
function p($var = null)
{
    ?>
    <pre>
	<? print_r($var); ?>
	</pre>
    <?
}

function e($var = null)
{
    p($var);

    exit;
}

function html($text): string
{
    return htmlspecialchars($text);
}

function opt($opt, $par, $par2 = '')
{
    if ($opt) {
        return $par;
    } else {
        return $par2;
    }
}

function isChecked($value): void
{
    if ($value) {
        echo ' checked=""';
    }
}

function isSelected($value): void
{
    if ($value) {
        echo ' selected=""';
    }
}

function declination($nNumber, array $arTitle)
{
    $arArray = array(
        2,
        0,
        1,
        1,
        1,
        2
    );
    return $arTitle[($nNumber % 100 > 4 && $nNumber % 100 < 20) ? 2 : $arArray[min($nNumber % 10, 5)]];
}