</main>

<footer class="footer site-footer">
  <div class="container">
    <div class="columns">
      <div class="column is-4">
        <p class="has-text-weight-bold mb-2">TypeSchema</p>
        <p>A JSON specification to describe data models.</p>
        <p class="mt-3">Version <?php echo $version; ?></p>
        <p class="mt-3">Part of the <a href="https://apioo.de">Apioo-Project</a></p>
      </div>
      <div class="column">
        <p class="footer-title">Documentation</p>
        <ul>
          <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\GettingStarted::class, 'show']); ?>">Getting Started</a></li>
          <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\Specification::class, 'show']); ?>">Specification</a></li>
          <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\TypeMapping::class, 'show']); ?>">Type Mapping</a></li>
          <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\Developer::class, 'show']); ?>">Developer</a></li>
          <li><a href="https://github.com/apioo/typeschema/blob/master/specification/typeschema.json">typeschema.json</a></li>
        </ul>
      </div>
      <div class="column">
        <p class="footer-title">Links</p>
        <ul>
          <li><a href="https://typeschema.org/">TypeSchema</a></li>
          <li><a href="https://typeapi.org/">TypeAPI</a></li>
          <li><a href="https://typehub.cloud/">TypeHub</a></li>
          <li><a href="https://sdkgen.app/">SDKgen</a></li>
          <li><a href="https://www.fusio-project.org/">Fusio</a></li>
          <li><a href="https://phpsx.org/">PSX</a></li>
        </ul>
      </div>
      <div class="column">
        <p class="footer-title">GitHub</p>
        <ul>
          <li><a href="https://github.com/apioo/typeschema">TypeSchema</a></li>
          <li><a href="https://github.com/apioo/typeapi">TypeAPI</a></li>
          <li><a href="https://github.com/apioo/fusio">Fusio</a></li>
          <li><a href="https://github.com/apioo/psx">PSX</a></li>
        </ul>
      </div>
      <div class="column">
        <p class="footer-title">Contact</p>
        <ul>
          <li><a href="https://discord.gg/eMrMgwsc6e">Discord</a></li>
          <li><a href="https://twitter.com/FusioAPI">Twitter</a></li>
          <li><a href="https://www.apioo.de/en/contact">Contact</a></li>
          <li><a href="https://www.apioo.de/en/imprint">Imprint</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

</body>
</html>
