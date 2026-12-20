<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?php echo $description ?? 'TypeSchema is a JSON specification to describe data models in a programming language neutral format.'; ?>">
  <meta name="keywords" content="<?php echo $keywords ?? 'JSON Schema, TypeSchema, Data, Model, Specification, Code Generation, Code Generator'; ?>">
  <title><?php if(isset($title)): ?><?php echo $title; ?><?php else: ?>TypeSchema<?php endif; ?></title>
  <link rel="icon" href="<?php echo $base; ?>/img/favicon.ico">
  <link rel="stylesheet" href="<?php echo $base; ?>/css/app.min.css?v=<?php echo filemtime(__DIR__ . '/../../../public/css/app.min.css'); ?>">
<?php if (empty($noindex)): ?>
  <link rel="canonical" href="<?php echo $router->getUrl($method, isset($parameters) ? (array) $parameters : []); ?>">
<?php else: ?>
  <meta name="robots" content="noindex">
<?php endif; ?>
  <script defer src="<?php echo $base; ?>/js/app.min.js?v=<?php echo filemtime(__DIR__ . '/../../../public/js/app.min.js'); ?>"></script>
<?php if (isset($js) && is_array($js)): ?>
  <?php foreach ($js as $link): ?><script src="<?php echo $link; ?>"></script>
<?php endforeach; ?>
<?php endif; ?>
  <script>
    var _paq = window._paq = window._paq || [];
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    (function() {
        var u="//matomo.apioo.de/";
        _paq.push(['setTrackerUrl', u+'matomo.php']);
        _paq.push(['setSiteId', '3']);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
    })();
  </script>
</head>
<body>
<?php
$version = require __DIR__ . '/version.php';
$navigation = [
    'Getting Started' => \App\Controller\GettingStarted::class,
    'Specification' => \App\Controller\Specification::class,
    'Integration' => \App\Controller\Integration::class,
    'Ecosystem' => \App\Controller\Ecosystem::class,
    'Tools' => \App\Controller\Tools::class,
    'History' => \App\Controller\History::class,
];
?>
<nav class="navbar site-navbar" aria-label="main navigation">
  <div class="container">
    <div class="navbar-brand">
      <a class="navbar-item has-text-weight-bold is-size-5" href="<?php echo $url; ?>">
        <img class="site-logo" src="<?php echo $base; ?>/img/logo.png" alt="" width="32" height="32">
        TypeSchema
      </a>
      <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="site-menu">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
      </a>
    </div>
    <div class="navbar-menu" id="site-menu">
      <div class="navbar-end">
<?php foreach ($navigation as $label => $controller): ?>
        <a class="navbar-item<?php echo str_starts_with($method[0], $controller) ? ' is-current' : ''; ?>" href="<?php echo $router->getAbsolutePath([$controller, 'show']); ?>"><?php echo $label; ?></a>
<?php endforeach; ?>
        <a class="navbar-item" href="https://github.com/apioo/typeschema">GitHub</a>
      </div>
    </div>
  </div>
</nav>

<main>
