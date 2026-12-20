<?php include __DIR__ . '/../inc/header.php'; ?>
<?php
$heading = 'Changelog';
$intro = 'Generate a changelog between two TypeSchema versions.';
include __DIR__ . '/_hero.php';

$levels = [
    \PSX\Schema\Inspector\SemVer::MAJOR => ['MAJOR', 'is-danger'],
    \PSX\Schema\Inspector\SemVer::MINOR => ['MINOR', 'is-info'],
    \PSX\Schema\Inspector\SemVer::PATCH => ['PATCH', 'is-success'],
];
?>

<section class="section site-section">
  <div class="container">
    <form method="post">
      <div class="columns">
<?php foreach (['left' => ['Old version', $left], 'right' => ['New version', $right]] as $name => [$label, $value]): ?>
        <div class="column">
          <div class="field">
            <label class="label" for="<?php echo $name; ?>"><?php echo $label; ?></label>
            <div class="control">
              <textarea id="<?php echo $name; ?>" name="<?php echo $name; ?>" rows="20" class="textarea" spellcheck="false" required><?php echo htmlspecialchars($value); ?></textarea>
            </div>
          </div>
        </div>
<?php endforeach; ?>
      </div>
      <button type="submit" class="button is-link">Generate</button>
    </form>

<?php if (isset($error)): ?>
    <div class="notification is-danger is-light mt-5" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php elseif (isset($generated)): ?>
    <h2 class="title is-4 mt-6">Changes</h2>
<?php if (empty($messages)): ?>
    <div class="notification">No changes found.</div>
<?php else: ?>
    <div class="table-container">
      <table class="table is-fullwidth is-hoverable">
        <tbody>
<?php foreach ($messages as [$level, $message]): ?>
<?php if (isset($levels[$level])): ?>
          <tr>
            <td class="is-narrow"><span class="tag <?php echo $levels[$level][1]; ?>"><?php echo $levels[$level][0]; ?></span></td>
            <td><?php echo htmlspecialchars($message); ?></td>
          </tr>
<?php endif; ?>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php endif; ?>
<?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../inc/footer.php'; ?>
