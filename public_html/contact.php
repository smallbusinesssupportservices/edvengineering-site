<?php
$page  = 'contact';
$title = 'Contact — Request a Proposal | EDV Engineering';
$desc  = 'Tell us about your water or wastewater project. Call or request a proposal — we reply '
       . 'within one business day.';

require __DIR__ . '/inc/icons.php';
$cfg = require __DIR__ . '/inc/config.php';

$sent = false;
$errors = [];
$old = ['name' => '', 'company' => '', 'email' => '', 'phone' => '', 'type' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Honeypot — bots fill hidden fields; humans don't.
    if (!empty($_POST['website'] ?? '')) {
        $sent = true; // silently accept & drop
    } else {
        foreach ($old as $k => $_) {
            $old[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        if ($old['name'] === '')                                   $errors['name']    = 'Please enter your name.';
        if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL))
                                                                   $errors['email']   = 'Please enter a valid email.';
        if (mb_strlen($old['message']) < 10)                       $errors['message'] = 'Please tell us a little about the project.';

        if (!$errors) {
            $to = $cfg['email'];
            $subject = 'Website inquiry from ' . $old['name'];
            $body = "New proposal request from edvengineering.com\n\n"
                  . "Name:    {$old['name']}\n"
                  . "Company: {$old['company']}\n"
                  . "Email:   {$old['email']}\n"
                  . "Phone:   {$old['phone']}\n"
                  . "Type:    {$old['type']}\n\n"
                  . "Message:\n{$old['message']}\n";
            $headers = 'From: website@edvengineering.com' . "\r\n"
                     . 'Reply-To: ' . $old['email'] . "\r\n"
                     . 'Content-Type: text/plain; charset=UTF-8';
            // mail() is a no-op without a configured MTA; swap for SMTP/PHPMailer in prod.
            @mail($to, $subject, $body, $headers);
            $sent = true;
            $old = array_fill_keys(array_keys($old), '');
        }
    }
}

require __DIR__ . '/inc/header.php';
$f = fn($k) => htmlspecialchars($old[$k] ?? '');
?>

<section class="section section--tight section--gray">
  <div class="container center">
    <p class="eyebrow">Contact</p>
    <h1>Let's talk about your project</h1>
    <p class="lead">Tell us about your water or wastewater project and we'll get back to you within
       one business day. Prefer to talk? Give us a call.</p>
  </div>
</section>

<section class="section">
  <div class="container split" style="grid-template-columns:1fr 1fr;align-items:start;gap:56px">
    <!-- Contact details -->
    <div>
      <h2>Reach us directly</h2>
      <ul class="contact-list" style="margin-top:24px">
        <li><?= icon('phone', 22) ?><span><span class="k">Phone</span><a href="tel:<?= $cfg['phone_href'] ?>"><?= htmlspecialchars($cfg['phone']) ?></a></span></li>
        <li><?= icon('mail', 22) ?><span><span class="k">Email</span><a href="mailto:<?= $cfg['email'] ?>"><?= htmlspecialchars($cfg['email']) ?></a></span></li>
        <li><?= icon('pin', 22) ?><span><span class="k">Office</span><?= htmlspecialchars($cfg['address']) ?><br><?= htmlspecialchars($cfg['city_state']) ?></span></li>
        <li><?= icon('clock', 22) ?><span><span class="k">Hours</span><?= htmlspecialchars($cfg['hours']) ?></span></li>
        <li><?= icon('shield', 22) ?><span><span class="k">Credentials</span><?= htmlspecialchars($cfg['pe_license']) ?> · <?= htmlspecialchars(implode(' · ', $cfg['affiliations'])) ?></span></li>
      </ul>
    </div>

    <!-- Form -->
    <div>
      <?php if ($sent): ?>
        <div class="alert alert--ok">Thanks — your request is in. We'll be in touch within one business day.</div>
      <?php elseif ($errors): ?>
        <div class="alert alert--err">Please fix the highlighted fields and try again.</div>
      <?php endif; ?>

      <form class="form" method="post" action="/contact.php" novalidate>
        <div class="row">
          <div>
            <label for="name">Name *</label>
            <input id="name" name="name" value="<?= $f('name') ?>" required>
            <?php if (!empty($errors['name'])): ?><small style="color:#b42318"><?= $errors['name'] ?></small><?php endif; ?>
          </div>
          <div>
            <label for="company">Company / Agency</label>
            <input id="company" name="company" value="<?= $f('company') ?>">
          </div>
        </div>
        <div class="row">
          <div>
            <label for="email">Email *</label>
            <input id="email" name="email" type="email" value="<?= $f('email') ?>" required>
            <?php if (!empty($errors['email'])): ?><small style="color:#b42318"><?= $errors['email'] ?></small><?php endif; ?>
          </div>
          <div>
            <label for="phone">Phone</label>
            <input id="phone" name="phone" value="<?= $f('phone') ?>">
          </div>
        </div>
        <div>
          <label for="type">Project type</label>
          <select id="type" name="type">
            <option value="">Select…</option>
            <option<?= $old['type'] === 'Water' ? ' selected' : '' ?>>Water</option>
            <option<?= $old['type'] === 'Wastewater' ? ' selected' : '' ?>>Wastewater</option>
            <option<?= $old['type'] === 'Permitting' ? ' selected' : '' ?>>Permitting</option>
            <option<?= $old['type'] === 'Other' ? ' selected' : '' ?>>Other</option>
          </select>
        </div>
        <div>
          <label for="message">About your project *</label>
          <textarea id="message" name="message" required><?= $f('message') ?></textarea>
          <?php if (!empty($errors['message'])): ?><small style="color:#b42318"><?= $errors['message'] ?></small><?php endif; ?>
        </div>
        <!-- honeypot -->
        <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
        <button class="btn btn--primary" type="submit">Send request</button>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
