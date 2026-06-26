<?php

namespace App\Support;

class NumberOrderingQuestion
{
    public static function isGameTitle(?string $title): bool
    {
        return str_contains((string) $title, 'ترتيب')
            && str_contains((string) $title, 'الأرقام');
    }

    /**
     * @return list<string>
     */
    public static function numbersFromText(?string $text): array
    {
        preg_match_all('/\d+/', (string) $text, $matches);

        return $matches[0] ?? [];
    }

    /**
     * @param  list<string|int|null>  $numbers
     * @return array{text: string, options: list<string>, correct_index: int}
     */
    public static function payload(array $numbers): array
    {
        $numbers = collect($numbers)
            ->map(fn ($number) => is_array($number) ? ($number['value'] ?? null) : $number)
            ->map(fn ($number) => trim((string) $number))
            ->filter(fn ($number) => $number !== '')
            ->values()
            ->all();

        $sorted = $numbers;
        usort($sorted, fn (string $a, string $b) => (int) $a <=> (int) $b);

        $options = collect([
            self::formatNumbers($sorted),
            self::formatNumbers(array_reverse($sorted)),
            self::formatNumbers(self::swapFirstPair($sorted)),
            self::formatNumbers(self::moveLastToFront($sorted)),
        ])
            ->unique()
            ->values()
            ->all();

        return [
            'text' => 'رتب الأرقام تصاعديًا: '.self::formatNumbers($numbers),
            'options' => $options,
            'correct_index' => 0,
        ];
    }

    /**
     * @param  list<string>  $numbers
     */
    private static function formatNumbers(array $numbers): string
    {
        return implode('، ', $numbers);
    }

    /**
     * @param  list<string>  $numbers
     * @return list<string>
     */
    private static function swapFirstPair(array $numbers): array
    {
        if (count($numbers) > 1) {
            [$numbers[0], $numbers[1]] = [$numbers[1], $numbers[0]];
        }

        return $numbers;
    }

    /**
     * @param  list<string>  $numbers
     * @return list<string>
     */
    private static function moveLastToFront(array $numbers): array
    {
        if (count($numbers) > 1) {
            array_unshift($numbers, (string) array_pop($numbers));
        }

        return $numbers;
    }
}
