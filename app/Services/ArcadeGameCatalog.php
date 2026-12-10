<?php

namespace App\Services;

class ArcadeGameCatalog
{
    public const ROUNDS_PER_GAME = 3;

    /**
     * Every arcade game from the Soorya Arcade demo.
     *
     * Only games marked as available are playable. The rest are shown as
     * "coming soon" so children can see what is on the way.
     *
     * @return array<string, array{
     *     key: string,
     *     title: string,
     *     emoji: string,
     *     subject: string,
     *     color: string,
     *     blurb: string,
     *     controls: string,
     *     fact: string,
     *     seconds: int,
     *     goal: int,
     *     rounds: int,
     *     reserved_minutes: int,
     *     available: bool
     * }>
     */
    public static function all(): array
    {
        $games = [
            ['bubbles', 'Element Bubble Blaster', '🧪', 'Chemistry', '#0ea5e9', 40, 650, 'Bubbles are falling! Shoot the REAL chemical elements like Na, K and He. Hit a fake symbol and you lose points!', 'Tap or click a bubble to fire', 'There are 118 known elements. Sodium’s symbol Na comes from its Latin name, natrium.'],
            ['lander', 'Apollo Moon Lander', '🌙', 'Space history', '#6366f1', 50, 650, 'Fire your thruster to land the lunar module gently on the pad — before the fuel runs out!', 'Hold 🔥 / ↑ / Space to thrust · ◀ ▶ to steer', 'In 1969, Apollo 11’s lunar module Eagle landed on the Moon with less than a minute of fuel to spare.'],
            ['ninja', 'Number Ninja', '🔪', 'Maths', '#ea580c', 40, 650, 'Fruit flies up with numbers on it. Swipe to slice ONLY the numbers that follow the rule!', 'Swipe / drag across the fruit', '2 is the only even prime number — every other even number can be divided by 2.'],
            ['flyer', 'Wright Flyer', '✈️', 'History of flight', '#0284c7', 45, 650, 'Keep the 1903 Wright Flyer in the air! Dodge the storm clouds and sand dunes and beat the real records.', 'Tap / ↑ / Space to lift', 'On 17 December 1903 the Wright Flyer flew 37 m in 12 seconds.'],
            ['immune', 'Immune Defender', '🦠', 'Biology', '#dc2626', 40, 650, 'Germs have invaded the bloodstream! Tap the germs to destroy them — but never hit your own red blood cells.', 'Tap or click germs', 'White blood cells are your body’s defenders — they hunt down germs that get inside you.'],
            ['stacker', 'Pyramid Stacker', '🔺', 'Ancient history', '#d97706', 60, 650, 'Drop each sliding stone block on top of the last. Perfect drops keep your pyramid wide!', 'Tap / Space to drop', 'The Great Pyramid of Giza used about 2.3 million stone blocks.'],
            ['circuit', 'Circuit Connect', '💡', 'Physics', '#facc15', 60, 550, 'Rotate the wire tiles to make a complete path from the battery to the bulb. Light it up!', 'Tap a tile to rotate it', 'Electricity only flows around a complete loop — a closed circuit.'],
            ['runner', 'Times-Table Runner', '🏃', 'Maths', '#16a34a', 45, 650, 'Sprint down the road and switch lanes to run through the gate with the correct answer!', '◀ ▶ / arrow keys, or tap left/right of the runner', 'Multiplication is repeated addition: 6 × 7 means six groups of seven — 42!'],
            ['sling', 'Gravity Slingshot', '🛰️', 'Space science', '#4f46e5', 50, 550, 'Launch your space probe and let the planets’ gravity bend its path into the target — just like Voyager!', 'Drag back from the probe and release', 'Voyager 2 used the gravity of Jupiter, Saturn and Uranus to reach Neptune in 1989.'],
            ['floatsink', 'Float or Sink?', '🌊', 'Physics', '#0891b2', 40, 600, 'Objects ride the conveyor belt. Decide fast — will each one FLOAT or SINK when it drops in the water?', 'Swipe ⬆ / ⬇, arrow keys, or the buttons', 'An object floats if it pushes aside water weighing as much as itself.'],
            ['ocean', 'Ocean Food Chain', '🐠', 'Biology', '#0e7490', 45, 650, 'You’re a little fish. Eat creatures smaller than you to grow — and escape anything bigger!', 'Move the mouse / drag your finger, or arrow keys', 'A food chain shows who eats whom: plankton → shrimp → fish → sharks.'],
            ['trebuchet', 'Trebuchet Challenge', '🎃', 'Physics & history', '#65a30d', 60, 450, 'Pull back, aim and launch pumpkins into the cart. Find the perfect angle and power!', 'Drag back and release to launch', 'Without air resistance, launching at 45° throws the farthest on flat ground.'],
            ['monsoon', 'Monsoon Tank Master', '🌾', 'Sri Lanka history', '#2563eb', 45, 550, 'Manage an ancient Sri Lankan tank (wewa). Keep the paddy fields green — without overflowing the dam!', 'Tap a gate to open or close it', 'King Parakramabahu said not one drop of rain should reach the sea without first being useful.'],
            ['planets', 'Planet Catcher', '🪐', 'Space science', '#7c3aed', 45, 600, 'Planets are raining from the sky! Catch them in the right order from the Sun.', 'Move the mouse / drag, or ◀ ▶', 'The planets in order from the Sun: Mercury, Venus, Earth, Mars, Jupiter, Saturn, Uranus, Neptune.'],
            ['morse', 'Morse Code Telegraph', '📡', 'History of technology', '#b45309', 50, 550, 'Be a telegraph operator! Tap for a dot and hold for a dash to send each word in Morse code.', 'Tap / hold the telegraph key, Space bar, or the button', 'In 1844 Samuel Morse sent: ‘What hath God wrought’.'],
            ['lever', 'Archimedes’ Lever', '⚖️', 'Physics', '#a16207', 75, 450, 'Balance the seesaw! Slide people and the pivot until the turning forces on both sides are equal.', 'Drag the child, dog or pivot along the plank', 'Archimedes said a long enough lever could move the Earth!'],
            ['pizza', 'Fraction Pizza', '🍕', 'Maths', '#e11d48', 50, 550, 'Customers order a fraction of a pizza. Tap the right number of slices and serve before they lose patience!', 'Tap slices, then tap 🛎 SERVE (or Space)', 'Equivalent fractions are equal: 1/2 = 2/4 = 4/8 = 6/12.'],
            ['ice', 'Ice Floe Escape', '🧊', 'Exploration history', '#0369a1', 50, 450, 'Like Shackleton’s crew, hop across the drifting ice floes to reach Elephant Island. Don’t fall in!', 'Arrow keys, buttons, or tap where you want to hop', 'In 1916 all 22 men waiting on Elephant Island were rescued.'],
            ['bee', 'Busy Bee Pollinator', '🐝', 'Biology', '#ca8a04', 40, 550, 'Collect pollen from a flower, then carry it to another flower of the SAME kind. Watch out for spiders!', 'Move the mouse / drag, or arrow keys', 'Bees carry pollen between flowers of the same kind — that’s how fruits grow.'],
            ['memory', 'Inventor Match', '🧠', 'Inventions', '#7c3aed', 60, 600, 'Flip the cards and match each famous inventor with their invention — as fast as you can!', 'Tap two cards to flip them', 'Alexander Graham Bell made the first telephone call in 1876.'],
        ];

        $catalog = [];

        // Games that have been extended past the default three rounds.
        $extendedRounds = [
            'bubbles' => 13,
            'lander' => 13,
        ];

        foreach ($games as [$key, $title, $emoji, $subject, $color, $seconds, $goal, $blurb, $controls, $fact]) {
            $rounds = $extendedRounds[$key] ?? self::ROUNDS_PER_GAME;

            $catalog[$key] = [
                'key' => $key,
                'title' => $title,
                'emoji' => $emoji,
                'subject' => $subject,
                'color' => $color,
                'blurb' => $blurb,
                'controls' => $controls,
                'fact' => $fact,
                'seconds' => $seconds,
                'goal' => $goal,
                'rounds' => $rounds,
                'reserved_minutes' => self::reservedMinutesFor($seconds, $rounds),
                'available' => in_array($key, [
                    'bubbles', 'lander', 'ninja', 'flyer', 'immune',
                    'stacker', 'circuit', 'runner', 'sling', 'floatsink',
                    'ocean', 'trebuchet', 'monsoon', 'planets', 'morse',
                    'lever', 'pizza', 'ice', 'bee', 'memory',
                ], true),
            ];
        }

        return $catalog;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function reservedMinutesFor(int $secondsPerRound, int $rounds = self::ROUNDS_PER_GAME): int
    {
        return max(1, (int) ceil(($secondsPerRound * $rounds) / 60));
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function available(): array
    {
        return array_filter(self::all(), fn (array $game): bool => $game['available']);
    }
}
