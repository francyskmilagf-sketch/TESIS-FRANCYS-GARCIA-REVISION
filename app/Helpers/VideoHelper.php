<?php

namespace App\Helpers;

class VideoHelper
{
    public static function fixEmbed(?string $embed): string
    {
        if (!$embed) {
            return '';
        }

        if (!str_contains($embed, 'allow="')) {
            if (str_contains($embed, 'vimeo')) {
                $embed = str_replace('<iframe ', '<iframe allow="autoplay; fullscreen; picture-in-picture" ', $embed);
            } else {
                $embed = str_replace('<iframe ', '<iframe allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" ', $embed);
            }
        }

        if (str_contains($embed, 'class="w-full h-full"')) {
            $embed = str_replace('class="w-full h-full"', 'class="absolute inset-0 w-full h-full"', $embed);
        }

        return $embed;
    }
}
