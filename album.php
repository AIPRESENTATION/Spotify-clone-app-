<!DOCTYPE html>
<html>
<head>
  <title>Spotify Clone</title>
  <link rel="stylesheet" href="main.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

  <div class="album-grid">
    <?php
      $json = file_get_contents("telugu_album.json");
      $albums = json_decode($json, true);

      foreach ($albums as $album) {
          echo '<div class="album-card">
                  <div class="album-image-container">
                    <img src="' . $album['cover'] . '" alt="' . $album['name'] . '">
                    <button class="album-play-button">
                      <i class="fa-solid fa-play"></i>
                    </button>
                  </div>
                  <h3 class="album-title">' . $album['name'] . '</h3>
                  <p class="album-artist">' . $album['artist'] . '</p>
                </div>';
      }
    ?>
  </div>

</body>
</html>
