<?php
declare(strict_types=1);

/*
 * Administration du site : achats, soirées, organisateurs, scénarios choisis.
 * Réservé aux comptes admin (php bin/create-codes.php --admin email).
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$admin = require_admin();

if (is_post()) {
    check_csrf();
    if (($_POST['action'] ?? '') === 'resend_code') {
        $row = q('SELECT * FROM access_codes WHERE id = ?', [post_int('code_id')])->fetch();
        if (!$row || !filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Cet achat n’a pas d’adresse e-mail.');
        } else {
            try {
                send_email(build_code_email($row));
                flash('success', 'E-mail d’achat renvoyé à ' . $row['email'] . '.');
            } catch (MailError $e) {
                flash('error', 'Échec de l’envoi : ' . $e->getMessage());
            }
        }
    }
    redirect('/admin/#achats');
}

$scenarios = scenarios();
$stats = q("SELECT
    (SELECT count(*) FROM organizers) AS organizers,
    (SELECT count(*) FROM parties) AS parties,
    (SELECT count(*) FROM participants) AS participants,
    (SELECT count(*) FROM participants WHERE send_status = 'sent') AS sent,
    (SELECT count(*) FROM participants WHERE send_status = 'failed') AS failed,
    (SELECT count(*) FROM access_codes WHERE stripe_session_id IS NOT NULL) AS sales,
    (SELECT coalesce(sum(amount_cents), 0) FROM access_codes WHERE stripe_session_id IS NOT NULL) AS revenue,
    (SELECT count(*) FROM access_codes WHERE used_at IS NULL) AS open_codes")->fetch();
$byScenario = [];
foreach (q('SELECT scenario, count(*) AS n FROM parties WHERE scenario IS NOT NULL GROUP BY scenario')->fetchAll() as $r) {
    $byScenario[$r['scenario']]['parties'] = (int) $r['n'];
}
foreach (q('SELECT scenario, count(*) AS n FROM access_codes WHERE stripe_session_id IS NOT NULL AND scenario IS NOT NULL GROUP BY scenario')->fetchAll() as $r) {
    $byScenario[$r['scenario']]['sales'] = (int) $r['n'];
}
$maxParties = max([1, ...array_map(static fn ($v) => $v['parties'] ?? 0, array_values($byScenario))]);

$purchases = q('SELECT c.*, o.email AS organizer_email, p.name AS party_name
                  FROM access_codes c
             LEFT JOIN organizers o ON o.id = c.redeemed_by
             LEFT JOIN parties p ON p.id = c.party_id
                 ORDER BY c.created_at DESC LIMIT 100')->fetchAll();
$parties = q("SELECT p.id, p.name, p.scenario, p.event_date, p.created_at, o.email AS organizer_email, o.unlimited,
                     c.code, c.amount_cents, c.stripe_session_id, c.created_at AS paid_at,
                     (SELECT count(*) FROM characters ch WHERE ch.party_id = p.id) AS characters,
                     (SELECT count(*) FROM participants x WHERE x.party_id = p.id AND x.character_id IS NOT NULL) AS assigned,
                     (SELECT count(*) FROM participants x WHERE x.party_id = p.id) AS participants,
                     (SELECT count(*) FROM participants x WHERE x.party_id = p.id AND x.send_status = 'sent') AS sent,
                     (SELECT count(*) FROM participants x WHERE x.party_id = p.id AND x.send_status = 'failed') AS failed
                FROM parties p JOIN organizers o ON o.id = p.organizer_id
           LEFT JOIN access_codes c ON c.party_id = p.id
               ORDER BY p.created_at DESC LIMIT 200")->fetchAll();
$organizers = q('SELECT o.id, o.email, o.created_at, o.unlimited, o.admin,
                        (SELECT count(*) FROM parties p WHERE p.organizer_id = o.id) AS parties
                   FROM organizers o ORDER BY o.created_at DESC LIMIT 200')->fetchAll();

page_header('Administration', $admin, 'admin');
?>
<h1>Administration</h1>

<ul class="stats admin-stats">
    <li><strong><?= h(format_price((int) $stats['revenue'])) ?></strong> encaissés</li>
    <li><strong><?= (int) $stats['sales'] ?></strong> achat<?= $stats['sales'] > 1 ? 's' : '' ?></li>
    <li><strong><?= (int) $stats['parties'] ?></strong> soirées</li>
    <li><strong><?= (int) $stats['organizers'] ?></strong> organisateurs</li>
    <li><strong><?= (int) $stats['participants'] ?></strong> inscrits</li>
    <li><strong><?= (int) $stats['sent'] ?></strong> fiches envoyées<?= $stats['failed'] ? ' · <span class="bad">' . (int) $stats['failed'] . ' en échec</span>' : '' ?></li>
</ul>

<section class="card" id="soirees" aria-labelledby="soirees-title">
    <h2 id="soirees-title">Enquêtes achetées et soirées (<?= count($parties) ?>)</h2>
    <?php if (!$parties): ?><p class="help">Aucune soirée pour l’instant.</p><?php else: ?>
    <div class="table-wrap"><table class="admin-table">
        <thead><tr><th>Enquête</th><th>Organisateur</th><th>Paiement</th><th>Soirée prévue</th><th>Inscrits</th><th>Rôles attribués</th><th>Fiches</th></tr></thead>
        <tbody>
        <?php foreach ($parties as $p): ?>
            <tr>
                <td><a href="/admin/soiree.php?id=<?= (int) $p['id'] ?>"><?= h($p['name']) ?></a><br><span class="meta"><?= h($p['scenario'] ? ($scenarios[$p['scenario']]['theme'] ?? '') : 'Écrite à la main') ?> · créée le <?= h(format_datetime($p['created_at'])) ?></span></td>
                <td class="email"><?= h($p['organizer_email']) ?></td>
                <td>
                    <?php if ($p['stripe_session_id']): ?><span class="paid">Payé <?= h(format_price((int) $p['amount_cents'])) ?></span><br><span class="meta"><?= h(format_datetime($p['paid_at'])) ?></span>
                    <?php elseif ($p['code']): ?>Code offert<br><span class="meta"><?= h($p['code']) ?></span>
                    <?php elseif ($p['unlimited']): ?>Compte illimité
                    <?php else: ?><span class="bad">Sans paiement</span><?php endif; ?>
                </td>
                <td><?= h(format_event_date($p['event_date'])) ?></td>
                <td><strong><?= (int) $p['participants'] ?></strong> / <?= (int) $p['characters'] ?></td>
                <td><?= (int) $p['assigned'] ?></td>
                <td><?= (int) $p['sent'] ?> envoyée<?= $p['sent'] > 1 ? 's' : '' ?><?= $p['failed'] ? '<br><span class="bad">' . (int) $p['failed'] . ' en échec</span>' : '' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>

<section class="card" aria-labelledby="sc-title">
    <h2 id="sc-title">Scénarios choisis</h2>
    <ul class="bars">
    <?php foreach ($scenarios as $key => $s): $n = $byScenario[$key]['parties'] ?? 0; ?>
        <li>
            <span class="bar-label"><?= h($s['name']) ?></span>
            <progress class="bar" max="<?= $maxParties ?>" value="<?= $n ?>"><?= $n ?></progress>
            <span class="bar-value"><?= $n ?> soirée<?= $n > 1 ? 's' : '' ?> · <?= $byScenario[$key]['sales'] ?? 0 ?> vendue<?= ($byScenario[$key]['sales'] ?? 0) > 1 ? 's' : '' ?></span>
        </li>
    <?php endforeach; ?>
    </ul>
</section>

<section class="card" id="achats" aria-labelledby="achats-title">
    <h2 id="achats-title">Achats et codes</h2>
    <?php if (!$purchases): ?><p class="help">Aucun achat pour l’instant.</p><?php else: ?>
    <div class="table-wrap"><table class="admin-table">
        <thead><tr><th>Date</th><th>Acheteur</th><th>Scénario</th><th>Montant</th><th>État</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($purchases as $c): ?>
            <tr>
                <td><?= h(format_datetime($c['created_at'])) ?></td>
                <td class="email"><?= h($c['email'] ?? '—') ?></td>
                <td><?= h($c['scenario'] ? ($scenarios[$c['scenario']]['name'] ?? $c['scenario']) : 'Libre') ?></td>
                <td><?= $c['stripe_session_id'] ? h(format_price((int) $c['amount_cents'])) : 'Offert' ?></td>
                <td>
                    <code><?= h($c['code']) ?></code><br>
                    <?php if ($c['party_id']): ?><a href="/admin/soiree.php?id=<?= (int) $c['party_id'] ?>">Soirée « <?= h($c['party_name']) ?> »</a>
                    <?php elseif ($c['used_at']): ?>Soirée supprimée
                    <?php elseif ($c['redeemed_by']): ?>Sur le compte <?= h($c['organizer_email']) ?>
                    <?php else: ?><span class="bad">Pas encore utilisé</span><?php endif; ?>
                </td>
                <td>
                    <?php if ($c['email']): ?>
                    <form method="post" action="/admin/">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="resend_code">
                        <input type="hidden" name="code_id" value="<?= (int) $c['id'] ?>">
                        <button type="submit" class="link-button">Renvoyer l’e-mail</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>



<section class="card" id="organisateurs" aria-labelledby="orga-title">
    <h2 id="orga-title">Organisateurs</h2>
    <div class="table-wrap"><table class="admin-table">
        <thead><tr><th>E-mail</th><th>Inscrit le</th><th>Soirées</th><th>Compte</th></tr></thead>
        <tbody>
        <?php foreach ($organizers as $o): ?>
            <tr>
                <td class="email"><?= h($o['email']) ?></td>
                <td><?= h(format_datetime($o['created_at'])) ?></td>
                <td><?= (int) $o['parties'] ?></td>
                <td><?= $o['admin'] ? 'Admin' : '' ?><?= $o['admin'] && $o['unlimited'] ? ', ' : '' ?><?= $o['unlimited'] ? 'Illimité' : '' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php
page_footer();
