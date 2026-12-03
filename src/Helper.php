<?php

use Dhenfie\Nuri\Nuri;

if (!function_exists('section')) {

    function section(string $name, string $value = null): void
    {
        $nuri = Nuri::getInstance();
        if (is_null($value)) {
            $nuri->section->start($name);
        } else {
            $nuri->section->create($name, $value);
        }
    }
}

if (!function_exists('endSection')) {

    function endSection(): void
    {
        $nuri = Nuri::getInstance();
        $nuri->section->end();
    }
}

if (!function_exists('renderSection')) {

    function renderSection(string $name): string
    {
        $nuri = Nuri::getInstance();
        return $nuri->section->getSection($name);
    }
}

if (!function_exists('includeTheme')) {

    /**
     * @throws Exception
     */
    function includeTheme(string $filename, array $data = null): void
    {
        $nuri = Nuri::getInstance();
        $nuri->file->include($filename, $data);
    }
}

if (!function_exists('extendTheme')) {

    /**
     * @throws Exception
     */
    function extendTheme(string $parent): void
    {
        $nuri = Nuri::getInstance();
        $nuri->extend($parent);
    }
}
