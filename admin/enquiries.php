<?php
/**
 * Admin — website enquiries.
 *
 * Every public form posts to api/enquiry.php, which stores the submission in
 * `enquiries` before emailing it. This page is where those rows are read, so
 * a lead whose notification email failed (mail_sent = 0) is still seen.
 * `is_read` doubles as "handled".
 */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/_layout.php';
require_admin();

$db = db();

$FORM_LABELS = [
    'contact' => 'Contact Form',
    'linen'   => 'Linen Enquiry',
    'silk'    => 'Silk Enquiry',
    'sample'  => 'Sample Request',
    'home'    => 'Homepage Enquiry',
];
$FILTERS = [
    ''        => 'All',
    'new'     => 'New',
    'handled' => 'Handled',
    'failed'  => 'Email failed',
];

// ── Handle POST: mark handled / new ──────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['enquiry_id'] ?? 0);
    if (!csrf_verify()) {
        flash('error', 'Invalid CSRF token.');
    } elseif ($id && in_array($_POST['action'] ?? '', ['mark_handled', 'mark_new'], true)) {
        $handled = ($_POST['action'] === 'mark_handled') ? 1 : 0;
        $db->prepare('UPDATE enquiries SET is_read = ? WHERE id = ?')->execute([$handled, $id]);
        flash('success', 'Enquiry #' . $id . ' marked as ' . ($handled ? 'handled' : 'new') . '.');
    }
    $qs = [];
    if (isset($FILTERS[$_POST['filter'] ?? '']) && ($_POST['filter'] ?? '') !== '') $qs['filter'] = $_POST['filter'];
    if (!empty($_POST['detail_id'])) $qs['id'] = (int)$_POST['detail_id'];
    header('Location: ' . SITE_URL . '/admin/enquiries' . ($qs ? '?' . http_build_query($qs) : ''));
    exit;
}

// ── Filters ───────────────────────────────────────────────────
$filter    = (string)($_GET['filter'] ?? '');
if (!isset($FILTERS[$filter])) $filter = '';
$detail_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$where = [
    ''        => '',
    'new'     => 'WHERE is_read = 0',
    'handled' => 'WHERE is_read = 1',
    'failed'  => 'WHERE mail_sent = 0',
][$filter];

$enquiries = $db->query(
    "SELECT id, form_type, name, email, phone, company, subject, message,
            mail_sent, is_read, created_at
     FROM enquiries $where
     ORDER BY created_at DESC, id DESC"
)->fetchAll();

$counts = $db->query(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(is_read = 0), 0) AS new_count,
            COALESCE(SUM(mail_sent = 0), 0) AS failed
     FROM enquiries'
)->fetch();

$detail = null;
if ($detail_id) {
    $stmt = $db->prepare('SELECT * FROM enquiries WHERE id = ?');
    $stmt->execute([$detail_id]);
    $detail = $stmt->fetch() ?: null;
}

$form_label = static fn(string $t): string => $FORM_LABELS[$t] ?? ucfirst($t);
$page_url   = static function (array $q) use ($filter): string {
    if ($filter !== '') $q = ['filter' => $filter] + $q;
    return SITE_URL . '/admin/enquiries' . ($q ? '?' . http_build_query($q) : '');
};

admin_html_open('Enquiries', 'enquiries');
?>

<style>
.enq-panel { background:#fff; border-radius:8px; box-shadow:0 1px 4px rgba(0,0,0,.07); margin-bottom:1.5rem; overflow:hidden; }
.enq-grid { display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; padding:1.25rem; }
.enq-section h4 { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.8px; color:#9ca3af; margin-bottom:.6rem; }
.enq-row { display:flex; gap:.5rem; font-size:.85rem; margin-bottom:.35rem; }
.enq-row strong { color:#374151; min-width:110px; flex-shrink:0; }
.enq-message { white-space:pre-wrap; font-size:.875rem; line-height:1.6; background:#fafafa; border:1px solid #f3f4f6; border-radius:6px; padding:.85rem 1rem; }
.enq-actions { display:flex; gap:.5rem; flex-wrap:wrap; padding:1rem 1.25rem; border-top:1px solid #f3f4f6; background:#fafafa; }
.badge-new     { background:#fef9c3; color:#713f12; }
.badge-handled { background:#dcfce7; color:#166534; }
.badge-failed  { background:#fee2e2; color:#991b1b; }
tr.is-new td:first-child { box-shadow: inset 3px 0 0 #C0282A; }
.enq-snippet { color:#6b7280; font-size:.78rem; max-width:340px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
@media (max-width: 900px) { .enq-grid { grid-template-columns:1fr; } }
</style>

<div class="stat-grid">
    <div class="stat-card"><div class="stat-label">Total enquiries</div><div class="stat-value"><?= (int)$counts['total'] ?></div></div>
    <div class="stat-card"><div class="stat-label">New</div><div class="stat-value stat-accent"><?= (int)$counts['new_count'] ?></div></div>
    <div class="stat-card"><div class="stat-label">Email failed</div><div class="stat-value"><?= (int)$counts['failed'] ?></div></div>
</div>

<?php if ((int)$counts['failed'] > 0): ?>
    <div class="alert alert-warning">
        <?= (int)$counts['failed'] ?> enquir<?= (int)$counts['failed'] === 1 ? 'y was' : 'ies were' ?> saved but the notification email did not go out.
        These leads are only here &mdash; <a href="<?= h(SITE_URL) ?>/admin/enquiries?filter=failed">review them</a>.
    </div>
<?php endif; ?>

<div class="filter-bar">
    <label>Show:</label>
    <?php foreach ($FILTERS as $val => $label): ?>
        <a href="<?= h(SITE_URL) ?>/admin/enquiries<?= $val !== '' ? '?filter=' . $val : '' ?>"
           class="btn <?= $filter === $val ? 'btn-primary' : 'btn-secondary' ?> btn-sm"><?= h($label) ?></a>
    <?php endforeach; ?>
</div>

<?php if ($detail): ?>
<?php
    $details = [];
    if (!empty($detail['details'])) {
        $decoded = json_decode((string)$detail['details'], true);
        if (is_array($decoded)) $details = $decoded;
    }
    $reply_subject = 'Re: ' . ($detail['subject'] ?: $form_label($detail['form_type'])) . ' — Fabloom';
    $wa_number = preg_replace('/\D+/', '', (string)$detail['phone']);
    if (strlen($wa_number) === 10) $wa_number = '91' . $wa_number;
?>
<div class="enq-panel">
    <div class="card-header" style="background:#f9fafb;">
        <div>
            <h2 style="font-size:1rem">
                Enquiry #<?= (int)$detail['id'] ?> &middot; <?= h($form_label($detail['form_type'])) ?>
                <span class="badge <?= $detail['is_read'] ? 'badge-handled' : 'badge-new' ?>" style="margin-left:.5rem"><?= $detail['is_read'] ? 'Handled' : 'New' ?></span>
                <?php if (!$detail['mail_sent']): ?><span class="badge badge-failed">Email failed</span><?php endif; ?>
            </h2>
            <div class="text-muted" style="font-size:.78rem;margin-top:2px">
                Received <?= h(date('d M Y, h:i A', strtotime($detail['created_at']))) ?>
            </div>
        </div>
        <a href="<?= h($page_url([])) ?>" class="btn btn-secondary btn-sm">Close</a>
    </div>

    <div class="enq-grid">
        <div class="enq-section">
            <h4>Contact</h4>
            <div class="enq-row"><strong>Name:</strong> <?= h($detail['name']) ?></div>
            <?php if ($detail['email']): ?>
                <div class="enq-row"><strong>Email:</strong> <a href="mailto:<?= h($detail['email']) ?>"><?= h($detail['email']) ?></a></div>
            <?php endif; ?>
            <?php if ($detail['phone']): ?>
                <div class="enq-row"><strong>Phone:</strong> <a href="tel:<?= h($detail['phone']) ?>"><?= h($detail['phone']) ?></a></div>
            <?php endif; ?>
            <?php if ($detail['company']): ?>
                <div class="enq-row"><strong>Company:</strong> <?= h($detail['company']) ?></div>
            <?php endif; ?>
            <?php if ($detail['subject']): ?>
                <div class="enq-row"><strong>Subject:</strong> <?= h($detail['subject']) ?></div>
            <?php endif; ?>
        </div>
        <div class="enq-section">
            <h4>Requirement</h4>
            <?php if (!$details): ?>
                <div class="text-muted" style="font-size:.85rem">No extra details on this form.</div>
            <?php endif; ?>
            <?php foreach ($details as $label => $value): ?>
                <div class="enq-row"><strong><?= h((string)$label) ?>:</strong> <?= h((string)$value) ?></div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($detail['message']): ?>
    <div style="padding:0 1.25rem 1.25rem;">
        <div class="enq-section"><h4>Message</h4></div>
        <div class="enq-message"><?= h($detail['message']) ?></div>
    </div>
    <?php endif; ?>

    <div style="padding:0 1.25rem 1.25rem;font-size:.78rem;" class="text-muted">
        <?php if ($detail['page_url']): ?>Sent from <?= h($detail['page_url']) ?><br><?php endif; ?>
        <?php if (!$detail['mail_sent'] && $detail['mail_error']): ?>Email error: <?= h($detail['mail_error']) ?><?php endif; ?>
    </div>

    <div class="enq-actions">
        <?php if ($detail['email']): ?>
            <a class="btn btn-primary btn-sm" href="mailto:<?= h($detail['email']) ?>?subject=<?= rawurlencode($reply_subject) ?>">Reply by email</a>
        <?php endif; ?>
        <?php if (strlen($wa_number) >= 11): ?>
            <a class="btn btn-secondary btn-sm" href="https://wa.me/<?= h($wa_number) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        <?php endif; ?>
        <form method="POST" style="margin-left:auto">
            <?= csrf_field() ?>
            <input type="hidden" name="enquiry_id" value="<?= (int)$detail['id'] ?>">
            <input type="hidden" name="detail_id" value="<?= (int)$detail['id'] ?>">
            <input type="hidden" name="filter" value="<?= h($filter) ?>">
            <?php if ($detail['is_read']): ?>
                <button type="submit" name="action" value="mark_new" class="btn btn-secondary btn-sm">Mark as new</button>
            <?php else: ?>
                <button type="submit" name="action" value="mark_handled" class="btn btn-primary btn-sm">Mark as handled</button>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2><?= h($FILTERS[$filter]) ?> enquiries <span class="text-muted" style="font-weight:400">(<?= count($enquiries) ?>)</span></h2>
    </div>
    <div class="table-wrap">
        <?php if (!$enquiries): ?>
            <p style="padding:1.5rem;color:#9ca3af;text-align:center;">No enquiries here.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Received</th>
                    <th>Form</th>
                    <th>From</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($enquiries as $e): ?>
                <?php $snippet = $e['message'] ?: ($e['subject'] ?: ''); ?>
                <tr class="<?= $e['is_read'] ? '' : 'is-new' ?>" style="<?= $detail_id === (int)$e['id'] ? 'background:#fff8f8;' : '' ?>">
                    <td style="font-weight:700;color:#C0282A"><?= (int)$e['id'] ?></td>
                    <td class="text-muted" style="white-space:nowrap"><?= h(date('d M Y, h:i A', strtotime($e['created_at']))) ?></td>
                    <td style="white-space:nowrap"><?= h($form_label($e['form_type'])) ?></td>
                    <td>
                        <div style="font-weight:600"><?= h($e['name']) ?></div>
                        <?php if ($e['email']): ?><div class="text-muted" style="font-size:.75rem"><?= h($e['email']) ?></div><?php endif; ?>
                        <?php if ($e['phone']): ?><div class="text-muted" style="font-size:.75rem"><?= h($e['phone']) ?></div><?php endif; ?>
                    </td>
                    <td><div class="enq-snippet"><?= h(mb_substr((string)$snippet, 0, 120)) ?></div></td>
                    <td style="white-space:nowrap">
                        <span class="badge <?= $e['is_read'] ? 'badge-handled' : 'badge-new' ?>"><?= $e['is_read'] ? 'Handled' : 'New' ?></span>
                        <?php if (!$e['mail_sent']): ?><span class="badge badge-failed">Email failed</span><?php endif; ?>
                    </td>
                    <td><a href="<?= h($page_url(['id' => (int)$e['id']])) ?>" class="btn btn-secondary btn-sm">View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php admin_html_close(); ?>
