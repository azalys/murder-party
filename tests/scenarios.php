<?php
declare(strict_types=1);

/*
 * Vérifie les scénarios prêts à jouer (sans base de données) :
 * 10 personnages, 4 indispensables, un seul tueur parmi eux, rubriques complètes,
 * et tout ce dont l'enquête a besoin connu des indispensables.
 * Usage : php tests/scenarios.php
 */

require dirname(__DIR__) . '/src/data.php';

$failures = 0;
$checks = 0;
function expect(bool $ok, string $message): void
{
    global $failures, $checks;
    $checks++;
    if (!$ok) {
        $failures++;
        fwrite(STDERR, "  ✗ $message\n");
    }
}

foreach (scenarios() as $key => $s) {
    foreach (['theme', 'players', 'name', 'pitch', 'notes', 'solution'] as $field) {
        expect(trim((string) ($s[$field] ?? '')) !== '', "$key : « $field » vide");
    }
    expect(mb_strlen($s['name']) <= 120, "$key : nom trop long");
    expect(mb_strlen($s['pitch']) <= 2000, "$key : pitch trop long");
    expect(mb_strlen($s['notes']) <= 20000 && mb_strlen($s['solution']) <= 20000, "$key : notes trop longues");

    $characters = $s['characters'];
    expect(count($characters) === 10, "$key : " . count($characters) . ' personnages au lieu de 10');
    $essential = array_filter($characters, static fn ($c) => $c['essential']);
    $killers = array_filter($characters, static fn ($c) => $c['killer']);
    expect(count($essential) === 4, "$key : " . count($essential) . ' indispensables au lieu de 4');
    expect(count($killers) === 1, "$key : " . count($killers) . ' tueurs au lieu de 1');
    $killer = reset($killers);
    expect($killer && $killer['essential'], "$key : le tueur doit être indispensable");
    // Les indispensables sont en tête : avec 4 joueurs, on attribue les 4 premiers.
    expect(array_keys($essential) === [0, 1, 2, 3], "$key : les indispensables doivent être les 4 premiers");
    // Le pitch et les notes sans spoiler ne nomment pas le tueur.
    $surname = explode(' ', $killer['name']);
    $surname = end($surname);
    expect(!str_contains($s['pitch'], $surname), "$key : le pitch nomme le tueur");
    expect(!str_contains($s['notes'], $surname), "$key : les notes sans spoiler nomment le tueur");
    expect(str_contains($s['solution'], $killer['name']), "$key : la solution ne nomme pas le tueur");

    $names = [];
    foreach ($characters as $i => $c) {
        $label = "$key / " . ($c['name'] ?? "#$i");
        expect(trim($c['name'] ?? '') !== '' && mb_strlen($c['name']) <= 120, "$label : nom invalide");
        $names[] = $c['name'];
        foreach (CHARACTER_FIELDS as $column => [, , $max]) {
            $value = $c[$column] ?? '';
            expect(trim($value) !== '', "$label : « $column » vide");
            expect(mb_strlen($value) <= $max, "$label : « $column » trop long");
        }
        // Seul le tueur avoue le meurtre dans sa fiche.
        $confesses = (bool) preg_match('/C’est toi qui as tué/u', $c['secrets']);
        expect($confesses === $c['killer'], "$label : aveu du meurtre " . ($c['killer'] ? 'absent' : 'présent à tort'));
    }
    expect(count(array_unique($names)) === 10, "$key : deux personnages ont le même nom");
    expect(scenario_cover($key) !== null, "$key : couverture public/covers/$key.webp manquante");
    foreach ($characters as $c) {
        expect(scenario_avatar($key, $c['name']) !== null, "$key / {$c['name']} : avatar manquant");
    }
    echo "  ✓ $key : « {$s['name']} », tueur : {$killer['name']}\n";
}

echo $failures ? "\n$failures problème(s) sur $checks vérifications.\n" : "$checks vérifications de scénarios réussies.\n";
exit($failures ? 1 : 0);
