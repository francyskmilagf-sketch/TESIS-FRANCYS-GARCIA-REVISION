<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForoConfig extends Model
{
    protected $table = 'foro_config';

    protected $fillable = [
        'reglas',
    ];

    public static function reglas(): string
    {
        $config = self::first();

        if (! $config) {
            $config = self::create([
                'reglas' => 'Reglas de participación del foro:' . PHP_EOL . PHP_EOL .
                    '1. Sea respetuoso con los demás participantes.' . PHP_EOL .
                    '2. Lea todos los mensajes antes de preguntar para evitar duplicados.' . PHP_EOL .
                    '3. Mantenga sus comentarios dentro de la temática del foro.' . PHP_EOL .
                    '4. Argumente sus ideas con fundamentos.' . PHP_EOL .
                    '5. No está permitido el spam ni contenido ofensivo.',
            ]);
        }

        return $config->reglas;
    }
}
