<?php
// src/Storage.php

final class Storage
{
    public function __construct(private string $filePath) {}

    public function load(): array
    {
        if (!file_exists($this->filePath)) {
            throw new RuntimeException("Файл данных не найден.");
        }
        $raw = file_get_contents($this->filePath);
        if ($raw === false) {
            throw new RuntimeException("Не удалось прочитать файл.");
        }
        try {
            $data = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RuntimeException("Повреждённый JSON: " . $e->getMessage());
        }
        if (!is_array($data)) {
            throw new RuntimeException("Ожидался массив данных.");
        }
        return $data;
    }

    public function save(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if (file_put_contents($this->filePath, $json) === false) {
            throw new RuntimeException("Не удалось сохранить данные.");
        }
    }
}