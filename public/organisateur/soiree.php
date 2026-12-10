<?php
declare(strict_types=1);

/*
 * Informations publiques de la soirée : nom, pitch, date, heure, lieu.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$event = event_settings();
$errors = [];

if (is_post()) {
    check_csrf();
    $event = [
        'name'       => post_string('name', 120),
        'pitch'      => post_string('pitch', 2000, true),
        'event_date' => post_string('event_date', 10),
        'event_time' => post_string('event_time', 5),
        'location'   => post_string('location', 500, true),
    ];
    if ($event['name'] === '') {
        $errors['name'] = 'Donne un nom à la murder party.';
    }
    if ($event['event_date'] !== '' && !DateTimeImmutable::createFromFormat('!Y-m-d', $event['event_date'])) {
        $errors['event_date'] = 'Date invalide.';
    }
    if ($event['event_time'] !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $event['event_time'])) {
        $errors['event_time'] = 'Heure invalide.';
    }
    if (!$errors) {
        q(
            'UPDATE event_settings SET name = ?, pitch = ?, event_date = ?, event_time = ?, location = ?, updated_at = now() WHERE id = 1',
            [$event['name'], $event['pitch'], $event['event_date'] ?: null, $event['event_time'] ?: null, $event['location']]
        );
        flash('success', 'Informations de la soirée enregistrées.');
        redirect('/organisateur/soiree.php');
    }
}

$time = $event['event_time'] ? substr($event['event_time'], 0, 5) : '';

page_header('Soirée — ' . $event['name'], $organizer, 'event');
?>
<h1>La soirée</h1>
<p class="lead">Ces informations apparaissent sur la page d’inscription et dans chaque e-mail. Le pitch est public : pas de spoiler !</p>

<form method="post" action="/organisateur/soiree.php" class="card">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Nom de la murder party</label>
        <input id="name" name="name" type="text" required maxlength="120" value="<?= h($event['name']) ?>">
        <?php if (isset($errors['name'])): ?><p class="field-error"><?= h($errors['name']) ?></p><?php endif; ?>
    </div>
    <div class="field">
        <label for="pitch">Pitch (sans spoiler)</label>
        <textarea id="pitch" name="pitch" rows="5" maxlength="2000"><?= h($event['pitch']) ?></textarea>
    </div>
    <div class="field-row">
        <div class="field">
            <label for="event_date">Date</label>
            <input id="event_date" name="event_date" type="date" value="<?= h($event['event_date']) ?>">
            <?php if (isset($errors['event_date'])): ?><p class="field-error"><?= h($errors['event_date']) ?></p><?php endif; ?>
        </div>
        <div class="field">
            <label for="event_time">Heure</label>
            <input id="event_time" name="event_time" type="time" value="<?= h($time) ?>">
            <?php if (isset($errors['event_time'])): ?><p class="field-error"><?= h($errors['event_time']) ?></p><?php endif; ?>
        </div>
    </div>
    <div class="field">
        <label for="location">Lieu</label>
        <textarea id="location" name="location" rows="2" maxlength="500"><?= h($event['location']) ?></textarea>
    </div>
    <button type="submit" class="button">Enregistrer</button>
</form>
<?php
page_footer();
