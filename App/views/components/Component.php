<?php

abstract class Component
{
    abstract public function render(): void;

    protected function e($text)
    {
        return htmlspecialchars($text ?? '');
    }

    public function asset($path)
    {
        $basePath = '/LabApp/public/';
        if (strpos($path, 'assets/') === 0) {
            return $basePath . ltrim($path, '/');
        }
        return $basePath . 'assets/' . ltrim($path, '/');
    }
}
