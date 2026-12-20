<?php include __DIR__ . '/../inc/header.php'; ?>
<?php include __DIR__ . '/_hero.php'; ?>

<section class="section site-section">
  <div class="container">
    <div class="columns">
      <div class="column">
        <form method="post">
          <div class="field">
            <label class="label" for="schema"><?php echo $inputLabel; ?></label>
            <div class="control">
              <textarea id="schema" name="schema" rows="20" class="textarea" spellcheck="false" required><?php echo htmlspecialchars($schema); ?></textarea>
            </div>
          </div>
          <button type="submit" class="button is-link">Migrate</button>
        </form>
      </div>
      <div class="column">
        <p class="label">TypeSchema</p>
<?php if (isset($error)): ?>
        <div class="notification is-danger is-light" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php elseif (isset($output)): ?>
        <figure class="code-file is-auto">
          <figcaption><span>typeschema.json</span><span>generated</span></figcaption>
          <pre><code class="language-json"><?php echo htmlspecialchars($output); ?></code></pre>
        </figure>
<?php else: ?>
        <div class="notification">The result appears here after you press <strong>Migrate</strong>.</div>
<?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../inc/footer.php'; ?>
