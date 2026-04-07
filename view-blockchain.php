<?php
include_once 'blockchain.php';
$bc = new Blockchain();
$chain = $bc->get_chain();
?><!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Blockchain Ledger</title>
<style>body{font-family:Arial,Helvetica,sans-serif;margin:20px}pre{background:#f7f7f7;padding:12px;border-radius:8px}</style>
</head><body>
<h1>Blockchain Ledger (Demo)</h1>
<p>This file logs important backend actions (login, logout, add, update, delete, uploads).</p>
<pre><?php echo htmlspecialchars(json_encode($chain, JSON_PRETTY_PRINT)); ?></pre>
</body></html>