<?php
// src/helpers.php

function render(string $templatePath, array $data = []): void
{
    // Извлекаем переменные из массива в локальную область видимости шаблона
    extract($data, EXTR_SKIP);
    require $templatePath;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}