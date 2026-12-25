<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public function __construct(private readonly string $viewsPath)
    {
    }

    /** @param array<string, mixed> $data */
    public function render(string $template, array $data = []): string
    {
        $content = $this->renderFile($template, $data);

        return $this->renderFile('layout', [
            'title' => $data['title'] ?? 'TenderBoard',
            'content' => $content,
        ]);
    }

    /** @param array<string, mixed> $data */
    private function renderFile(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);

        ob_start();
        require $this->viewsPath . '/' . $template . '.php';

        return (string) ob_get_clean();
    }
}