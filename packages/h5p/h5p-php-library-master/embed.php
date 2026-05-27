<!doctype html>
<html lang="<?php echo $lang; ?>" class="h5p-iframe">
<head>
  <meta charset="utf-8">
  <title><?php echo $content['title']; ?></title>
  <?php for ($i = 0, $s = count($scripts); $i < $s; $i++) { ?>
    <script src="<?php echo $scripts[$i]; ?>"></script>
  <?php } ?>
  <?php for ($i = 0, $s = count($styles); $i < $s; $i++) { ?>
    <link rel="stylesheet" href="<?php echo $styles[$i]; ?>">
  <?php } ?>
  <?php if (! empty($additional_embed_head_tags)) {
      echo implode("\n", $additional_embed_head_tags);
  } ?>
</head>
<body>
  <div class="h5p-content" data-content-id="<?php echo $content['id']; ?>"></div>
  <script>
    H5PIntegration = <?php echo json_encode($integration); ?>;
  </script>
</body>
</html>
