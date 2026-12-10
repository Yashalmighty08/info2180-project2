<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
?>
<div class="page-head">
    <h1>Dashboard</h1>
    <a href="#" class="btn" data-page="new_contact">+ Add New Contact</a>
</div>
<div class="filters" id="filters">
    <button type="button" class="btn btn-secondary active" data-filter="all">All Contacts</button>
    <button type="button" class="btn btn-secondary" data-filter="sales">Sales leads</button>
    <button type="button" class="btn btn-secondary" data-filter="support">Support</button>
    <button type="button" class="btn btn-secondary" data-filter="mine">Assigned to me</button>
</div>
<div class="table-wrap">
    <table id="contacts-table">
        <thead><tr><th>Name</th><th>Email</th><th>Company</th><th>Type</th><th></th></tr></thead>
        <tbody id="contacts-body"></tbody>
    </table>
</div>
<p id="contacts-empty" class="muted" hidden>No contacts found.</p>