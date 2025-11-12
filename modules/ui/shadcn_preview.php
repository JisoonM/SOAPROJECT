<?php
// modules/ui/shadcn_preview.php
// Demo page showing CSS-only ShadCN-style components.
$extra_css = [ '/SOA/assets/css/shadcn.css' ];
require_once __DIR__ . '/../../includes/header.php';

if (!is_logged_in()) {
    header('Location: /SOA/index.php');
    exit;
}
?>
<div class="ui-container">
  <h1>ShadCN-style CSS Components (Reference)</h1>

  <div class="ui-card">
    <h3>Buttons</h3>
    <p class="muted small">Primary, secondary and ghost variants</p>
    <div style="margin-top:12px">
      <a class="btn btn-primary" href="#">Primary</a>
      <button class="btn btn-secondary">Secondary</button>
      <button class="btn btn-ghost">Ghost</button>
    </div>
  </div>

  <div class="ui-card">
    <h3>Form controls</h3>
    <div class="form-row" style="margin-top:8px">
      <div class="label">Full name</div>
      <input class="input col" type="text" placeholder="First Last">
    </div>
    <div class="form-row">
      <div class="label">Grade</div>
      <input class="input" type="text" placeholder="Grade 1">
      <div style="width:16px"></div>
      <div class="label">Tuition</div>
      <input class="input" type="number" value="0.00">
    </div>
  </div>

  <div class="ui-card">
    <h3>Table</h3>
    <table class="ui-table" style="margin-top:8px">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Grade</th><th>Balance</th><th>Status</th></tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>Garcia, Ana</td><td>Grade 3</td><td>₱1,200.00</td><td><span class="badge">Due</span></td></tr>
        <tr><td>2</td><td>Lopez, Carlos</td><td>Grade 5</td><td>₱0.00</td><td><span class="badge success">Paid</span></td></tr>
        <tr><td>3</td><td>Reyes, Maria</td><td>Grade 1</td><td>₱600.00</td><td><span class="badge warn">Partial</span></td></tr>
      </tbody>
    </table>
  </div>

  <div class="ui-card">
    <h3>Card with actions</h3>
    <p class="muted small">Student quick actions</p>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
      <div>
        <strong>Lopez, Carlos</strong><br>
        <span class="muted small">Grade 5 — ₱0.00</span>
      </div>
      <div>
        <a class="btn btn-primary" href="#">View SOA</a>
        <button class="btn btn-secondary">Record Payment</button>
      </div>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
