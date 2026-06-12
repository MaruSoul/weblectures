<?php

namespace App\Services;

class LectureRepository
{
    /**
     * Повертає всі лекції, відсортовані за номером.
     *
     * @return array<int, array>
     */
    public function all(): array
    {
        $files = glob(base_path('content/lectures/*.php')) ?: [];
        $lectures = [];

        foreach ($files as $file) {
            $lecture = require $file;
            if (is_array($lecture) && isset($lecture['slug'])) {
                $lectures[] = $lecture;
            }
        }

        usort($lectures, fn ($a, $b) => ($a['number'] ?? 0) <=> ($b['number'] ?? 0));

        return $lectures;
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->all() as $lecture) {
            if ($lecture['slug'] === $slug) {
                return $lecture;
            }
        }

        return null;
    }

    /**
     * Сусідні лекції для навігації "попередня / наступна".
     *
     * @return array{prev: ?array, next: ?array}
     */
    public function neighbours(string $slug): array
    {
        $all = $this->all();
        $prev = $next = null;

        foreach ($all as $i => $lecture) {
            if ($lecture['slug'] === $slug) {
                $prev = $all[$i - 1] ?? null;
                $next = $all[$i + 1] ?? null;
                break;
            }
        }

        return ['prev' => $prev, 'next' => $next];
    }
}
