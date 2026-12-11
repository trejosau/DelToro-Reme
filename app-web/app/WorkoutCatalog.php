<?php

namespace App;

use Illuminate\Support\Str;

class WorkoutCatalog
{
    private const HOME = [
        [
            ['Sentadilla a una silla', '8–12 rep', 'Silla firme', 'Baja con control. Apoya el peso sobre todo el pie.'],
            ['Lagartijas inclinadas', '8–12 rep', 'Pared o superficie estable', 'Mantén el cuerpo alineado. Usa la pared si necesitas menos esfuerzo.'],
            ['Remo boca abajo en W', '8–12 rep', 'Sin equipo', 'Junta suavemente los omóplatos y vuelve despacio.'],
            ['Puente de glúteos', '8–12 rep', 'Sin equipo', 'Eleva la cadera sin arquear la espalda.'],
            ['Abdominales dead bug', '6–10 rep por lado', 'Sin equipo', 'Extiende brazo y pierna contrarios manteniendo la espalda estable.'],
            ['Elevaciones de talones', '10–15 rep', 'Pared para apoyo', 'Apóyate si lo necesitas y baja lentamente.'],
        ],
        [
            ['Desplante hacia atrás con apoyo', '6–10 rep por lado', 'Pared para apoyo', 'Acorta el paso si necesitas más estabilidad.'],
            ['Lagartijas en pared', '8–12 rep', 'Pared', 'Coloca las manos a la altura de los hombros y controla la bajada.'],
            ['Elevaciones en Y boca abajo', '8–12 rep', 'Sin equipo', 'Eleva los brazos poco a poco sin encoger los hombros.'],
            ['Bisagra de cadera', '8–12 rep', 'Sin equipo', 'Lleva la cadera hacia atrás con las rodillas ligeramente flexionadas.'],
            ['Abdominales bird dog', '6–10 rep por lado', 'Sin equipo', 'Extiende brazo y pierna contrarios sin girar la cadera.'],
            ['Plancha lateral con rodillas apoyadas', '15–25 s por lado', 'Sin equipo', 'Mantén el codo bajo el hombro y respira con normalidad.'],
        ],
    ];

    private const GYM = [
        [
            ['Prensa de piernas', '8–12 rep', 'Prensa', 'Ajusta el respaldo y evita bloquear las rodillas.'],
            ['Press de pecho en máquina', '8–12 rep', 'Máquina de pecho', 'Ajusta el asiento para que las asas queden a la altura del pecho.'],
            ['Remo sentado en polea', '8–12 rep', 'Polea baja', 'Lleva los codos hacia atrás sin balancear el torso.'],
            ['Curl femoral sentado', '8–12 rep', 'Máquina de femorales', 'Mantén la cadera apoyada y controla el regreso.'],
            ['Press de hombros con mancuernas', '8–12 rep', 'Mancuernas', 'Usa una carga que puedas controlar sin arquear la espalda.'],
            ['Abdominales dead bug', '6–10 rep por lado', 'Tapete', 'Mantén la espalda estable durante el movimiento.'],
        ],
        [
            ['Sentadilla con mancuerna al pecho', '8–12 rep', 'Mancuerna', 'Usa una carga ligera y una profundidad que puedas controlar.'],
            ['Press inclinado con mancuernas', '8–12 rep', 'Banco y mancuernas', 'Apoya los pies y baja con control.'],
            ['Jalón al pecho', '8–12 rep', 'Polea alta', 'Lleva la barra hacia la parte alta del pecho sin tirones.'],
            ['Peso muerto rumano con mancuernas', '8–12 rep', 'Mancuernas', 'Lleva la cadera hacia atrás con las pesas cerca de las piernas.'],
            ['Elevaciones laterales', '10–12 rep', 'Mancuernas', 'Eleva los brazos con una carga ligera y sin impulso.'],
            ['Press Pallof', '8–12 rep por lado', 'Polea', 'Extiende los brazos sin dejar que el torso rote.'],
        ],
    ];

    public static function session(int $day, int $available, array $profile, ?int $strengthIndex): array
    {
        $gym = ($profile['location'] ?? 'home') === 'gym';
        $location = $gym ? 'Gimnasio' : 'Casa';
        $strength = $strengthIndex !== null;
        $minutes = min($available, $strength ? 55 : 25);
        $warmup = $minutes >= 20 ? 4 : 2;
        $cooldown = $minutes >= 20 ? 4 : 2;

        if ($strength) {
            $moves = ($gym ? self::GYM : self::HOME)[$strengthIndex % 2];
            if (! $gym && ($profile['equipment'] ?? 'none') === 'dumbbells') {
                $moves[2] = ['Remo con mancuerna', '8–12 rep por lado', 'Mancuerna', 'Apoya la mano libre en una superficie firme y evita girar el torso.'];
            }
            $count = $minutes < 15 ? 3 : ($minutes < 24 ? 4 : 6);
            $main = $minutes - $warmup - $cooldown;
            $sets = $main >= 26 && $profile['experience'] === 'intermediate' ? 3 : ($main >= 16 ? 2 : 1);
            $rest = $sets > 1 ? 'Descansa 60–90 s entre series.' : 'Descansa lo necesario entre ejercicios.';
            $blocks = [
                self::block('Calentamiento', $warmup, 'Movilidad de hombros, cadera y tobillos. Empieza con movimientos suaves.'),
                [
                    'title' => 'Circuito de fuerza',
                    'minutes' => $main,
                    'note' => $rest.' Mantén un esfuerzo que te permita mover con control.',
                    'exercises' => array_map(
                        fn (array $move) => self::exercise($move[0], $sets.' '.($sets === 1 ? 'serie' : 'series').' · '.$move[1], $move[2], $move[3]),
                        array_slice($moves, 0, $count)
                    ),
                ],
                self::block('Vuelta a la calma', $cooldown, 'Estiramientos suaves de pecho, cadera y piernas. Respira sin forzar.'),
            ];
            $title = 'Fuerza de cuerpo completo';
            $reason = 'Trabaja tren inferior, empuje y espalda según el tiempo que tienes.';
        } else {
            $main = $minutes - $warmup - $cooldown;
            $cardio = $profile['goal'] !== 'mobility';
            $blocks = [
                self::block('Calentamiento', $warmup, 'Respiración tranquila, círculos de hombros y movilidad de tobillos.'),
                [
                    'title' => $cardio ? 'Cardio suave y movilidad' : 'Movilidad y abdomen',
                    'minutes' => $main,
                    'note' => 'Haz una ronda y repite si queda tiempo y te sientes cómodo.',
                    'exercises' => [
                        $cardio
                            ? self::exercise($gym ? 'Bicicleta estática' : 'Marcha en el sitio con pasos laterales', max(2, $main - 5).' min', $gym ? 'Bicicleta' : 'Sin equipo', 'Mantén un ritmo que te permita hablar con comodidad.')
                            : self::exercise('Rotación torácica de lado', '6–8 rep por lado', 'Tapete opcional', 'Gira despacio y detente antes de sentir molestia.'),
                        self::exercise('Gato y vaca', '6–8 rep', 'Tapete opcional', 'Alterna suavemente entre redondear y extender la espalda.'),
                        self::exercise('Abdominales bird dog', '6 rep por lado', 'Tapete opcional', 'Extiende brazo y pierna contrarios y vuelve con control.'),
                        self::exercise('Estiramiento de flexores de cadera', '20 s por lado', 'Sin equipo', 'Mantén una tensión suave y respira normalmente.'),
                    ],
                ],
                self::block('Vuelta a la calma', $cooldown, 'Baja el ritmo y estira suavemente los grupos que trabajaste.'),
            ];
            $title = $cardio ? 'Cardio suave y movilidad' : 'Movilidad y abdomen';
            $reason = 'Mantén la actividad con una intensidad suave.';
        }

        return [
            'id' => (string) Str::uuid(),
            'day' => $day,
            'minutes' => $minutes,
            'kind' => $strength ? 'strength' : 'recovery',
            'location' => $location,
            'title' => $title,
            'reason' => $reason,
            'blocks' => $blocks,
        ];
    }

    private static function block(string $title, int $minutes, string $note): array
    {
        return ['title' => $title, 'minutes' => $minutes, 'note' => $note, 'exercises' => []];
    }

    private static function exercise(string $name, string $dose, string $equipment, string $tip): array
    {
        return compact('name', 'dose', 'equipment', 'tip');
    }

    public static function isStrength(?array $session): bool
    {
        return ($session['kind'] ?? null) === 'strength' || ($session['title'] ?? null) === 'Fuerza básica';
    }
}
