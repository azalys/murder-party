<?php
declare(strict_types=1);

/*
 * Administration : détail d'une soirée et renvoi des fiches aux joueurs.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$admin = require_admin();
$id = isset($_GET['id']) && is_string($_GET['id']) && ctype_digit($_GET['id']) ? (int) $_GET['id'] : 0;
$party = q('SELECT p.*, o.email AS organizer_email FROM parties p JOIN organizers o ON o.id = p.organizer_id WHERE p.id = ?', [$id])->fetch();
if (!$party) {
    flash('error', 'Cette soirée n’existe pas.');
    redirect('/admin/#soirees');
}
$self = '/admin/soiree.php?id=' . $id;

if (is_post()) {
    check_csrf();
    if (($_POST['action'] ?? '') === 'resend') {
        $problem = party_incomplete($party);
        $result = $problem ? ['error', $problem] : transaction(function () use ($id, $party) {
            $p = q('SELECT * FROM participants WHERE id = ? AND party_id = ? FOR UPDATE', [post_int('participant_id'), $id])->fetch();
            if (!$p || !$p['character_id']) {
                return ['error', 'Ce joueur n’a pas de personnage attribué.'];
            }
            $character = find_character($id, (int) $p['character_id']);
            try {
                send_email(build_character_email($party, $p, $character));
            } catch (MailError $e) {
                q("UPDATE participants SET send_status = 'failed', last_error = ? WHERE id = ?", [mb_substr($e->getMessage(), 0, 1000), $p['id']]);
                return ['error', 'Échec de l’envoi à ' . $p['first_name'] . ' : ' . $e->getMessage()];
            }
            q("UPDATE participants SET send_status = 'sent', last_error = NULL, last_sent_at = now(), last_sent_character_id = character_id WHERE id = ?", [$p['id']]);
            return ['success', 'Fiche « ' . $character['name'] . ' » renvoyée à ' . $p['first_name'] . ' (' . $p['email'] . ').'];
        });
        flash($result[0], $result[1]);
    }
    redirect($self . '#joueurs');
}

$participants = q('SELECT x.*, c.name AS character_name FROM participants x LEFT JOIN characters c ON c.id = x.character_id
                    WHERE x.party_id = ? ORDER BY x.created_at', [$id])->fetchAll();
$code = q('SELECT * FROM access_codes WHERE party_id = ?', [$id])->fetch();
$scenario = $party['scenario'] ? (scenarios()[$party['scenario']] ?? null) : null;

page_header('Admin — ' . $party['name'], $admin, 'admin');
?>
<p class="back"><a href="/admin/#soirees">← Administration</a></p>
<h1><?= h($party['name']) ?></h1>
<section class="card">
    <dl class="recap">
        <div><dt>Organisateur</dt><dd class="email"><?= h($party['organizer_email']) ?></dd></div>
        <div><dt>Scénario</dt><dd><?= h($scenario ? $scenario['theme'] . ' · ' . $scenario['name'] : 'Écrit à la main') ?></dd></div>
        <div><dt>Date</dt><dd><?= h(format_event_date($party['event_date'])) ?> <?= h(format_event_time($party['event_time'])) ?></dd></div>
        <div><dt>Lieu</dt><dd><?= h($party['location'] ?: '—') ?></dd></div>
        <div><dt>Achat</dt><dd><?= $code ? h($code['code'] . ($code['stripe_session_id'] ? ' · ' . format_price((int) $code['amount_cents']) . ' · ' . format_datetime($code['created_at']) : ' · offert')) : 'Aucun (compte illimité)' ?></dd></div>
        <div><dt>Page d’inscription</dt><dd><a href="<?= h(public_party_path($party)) ?>" target="_blank" rel="noopener"><?= h(public_party_url($party)) ?></a></dd></div>
    </dl>
</section>

<section class="card" id="joueurs" aria-labelledby="joueurs-title">
    <h2 id="joueurs-title">Joueurs (<?= count($participants) ?>)</h2>
    <?php if ($problem = party_incomplete($party)): ?><p class="help"><?= h($problem) ?></p><?php endif; ?>
    <?php if (!$participants): ?><p class="help">Aucun inscrit.</p><?php else: ?>
    <div class="table-wrap"><table class="admin-table">
        <thead><tr><th>Joueur</th><th>Personnage</th><th>Fiche</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($participants as $p): ?>
            <tr>
                <td><?= h($p['first_name']) ?><br><span class="email meta"><?= h($p['email']) ?></span></td>
                <td><?= h($p['character_name'] ?? '—') ?></td>
                <td>
                    <?php if ($p['send_status'] === 'sent'): ?>Envoyée le <?= h(format_datetime($p['last_sent_at'])) ?>
                    <?php elseif ($p['send_status'] === 'failed'): ?><span class="bad">Échec</span><br><span class="meta"><?= h($p['last_error']) ?></span>
                    <?php else: ?>Pas envoyée<?php endif; ?>
                </td>
                <td>
                    <?php if ($p['character_id']): ?>
                    <form method="post" action="<?= h($self) ?>" data-confirm="<?= h('Envoyer la fiche « ' . $p['character_name'] . ' » à ' . $p['email'] . ' ?') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="resend">
                        <input type="hidden" name="participant_id" value="<?= (int) $p['id'] ?>">
                        <button type="submit" class="button button-secondary"><?= $p['send_status'] === 'sent' ? 'Renvoyer' : 'Envoyer' ?> la fiche</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php
page_footer();
