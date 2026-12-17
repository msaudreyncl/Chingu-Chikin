<?php

function storefront_icon(string $name): string
{
    static $icons = [];
    if (!isset($icons[$name])) {
        $source = file_get_contents(__DIR__ . '/../../public/assets/icons/tabler/' . $name . '.svg');
        $icons[$name] = preg_replace(
            '/<!--[\s\S]*?-->|\s+(?:width|height)="24"/',
            '',
            str_replace('<svg', '<svg aria-hidden="true" focusable="false"', str_replace('stroke-width="2"', 'stroke-width="1.75"', $source))
        );
    }

    return $icons[$name];
}