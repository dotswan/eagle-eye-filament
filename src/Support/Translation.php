<?php

declare(strict_types=1);

namespace Dotswan\EagleEyeFilament\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Translation\FileLoader;
use Illuminate\Translation\Translator;

final class Translation
{
    public const string NAMESPACE = 'eagle-eye-filament';

    private const string ENGLISH = 'en';

    private static ?Translator $english = null;

    /** @param array<string, int|float|string> $replace */
    public static function get(string $key, array $replace = []): string
    {
        $key = self::NAMESPACE.'::'.$key;

        return (string) self::translator($key)->get($key, $replace);
    }

    /** @param array<string, int|float|string> $replace */
    public static function choice(string $key, int $count, array $replace = []): string
    {
        $key = self::NAMESPACE.'::'.$key;

        return self::translator($key)->choice($key, $count, $replace);
    }

    private static function translator(string $key): Translator
    {
        $host = app(Translator::class);

        if ($host->has($key)) {
            return $host;
        }

        if (! self::$english instanceof Translator) {
            $loader = new FileLoader(new Filesystem(), []);
            $loader->addNamespace(self::NAMESPACE, __DIR__.'/../../lang');
            self::$english = new Translator($loader, self::ENGLISH);
            self::$english->setFallback(self::ENGLISH);
        }

        return self::$english;
    }
}
