<?php
require __DIR__ . '/includes/db.php';
?>

<!DOCTYPE html>
<html lang="de" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Luks_Page</title>
  <link rel="icon" href="img/logo.png">
  <link rel="stylesheet" href="assets/main.css">
</head>
<body>

<!--Navigation-->
<div class="navbar navbar-expand-lg pill-nav shadow-lg fixed-top" data-bs-theme="dark">
  <div class="navbar-nav">
    <a class="nav-link" href="#about">Über mich</a>
    <a class="nav-link" href="#projects">Projekte</a>
    <a class="nav-link" href="#faq">FaQ</a>
    <a class="nav-link" href="#contact">Kontakt</a>
  </div>
</div><br>

<!--Carousel-->
<div id="carouselExampleFade" class="carousel slide carousel-fade">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/carousel/yt.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/carousel/tv.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/carousel/vfx.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/carousel/cd.png" class="d-block w-100" alt="...">
    </div>
  </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!--About-->
<div id="about" class="p-5 font-luks">
  <h2 class="fw-bold">Über mich</h2>
  <p>Hi, ich bin Luks (oder halt mein echter Name: Lukas)!</p>
  <p>Eigentlich habe ich keine Ahnung, was genau ich hier hinschreiben soll, aber ein paar Sachen gibt es schon:</p>
  <p>Ich schneide Videos, bastle an VFX, mache YouTube-Videos und streame auf Twitch. Wenn ich nicht gerade cutte, code ich: Websites, Tools oder kleine Spiele :)</p>
  <p>Hier findest du meine Projekte. Viel Spaß beim Durchschauen >.<</p>
</div>
  
<!--Project_Title-->
<div id="projects" class="px-5 font-luks">
  <h2 class="fw-bold">Meine Projekte</h2>
</div><br>

<!--Projects_Filter-->
<div class="container">
<div class="dropdown">
  <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
    Filter
  </button>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="index.php">Filter entfernen</a></li>
    <?php
    $ergebnis = mysqli_query($db, "SELECT * from types");
    while($row = mysqli_fetch_object($ergebnis))
    { ?>
    <li><a class="dropdown-item" href="index.php?type=<?= $row->t_id ?>#projects"><?= $row->t_name ?></a></li>
    <?php } ?>
 </ul>
</div>
</div><br>

<!--Projects-->
<div class="container">
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
  <?php
  if(isset($_GET["type"])) {
    $type = (int)$_GET["type"];
    $ergebnis = mysqli_query($db, "SELECT * from projects where p_type = $type");
  }
  else {
    $ergebnis = mysqli_query($db, "SELECT * from projects");
  }
  while($row = mysqli_fetch_object($ergebnis)) {
  $bild = "img/cards/$row->p_id.png";
  if(!file_exists("img/cards/$row->p_id.png")) {
    $bild = "img/cards/not_found.png";
  }
  ?>
    <div class="col">
    <div class="card h-100">
      <img src="<?= $bild ?>" class="card-img-top" alt="...">
        <div class="card-body">
        <h5 class="card-title"><?= $row->p_name ?></h5>
        <p class="card-text"><?= $row->p_note ?></p>
        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#<?= $row->p_id ?>">Mehr Informationen</a>
      </div>
    </div>
  </div>
  <?php } ?>
</div>
</div>

<!--Modal-->
<div>
<?php
$ergebnis = mysqli_query($db, "SELECT * from projects");
while($row = mysqli_fetch_object($ergebnis))
{ ?>
<div class="modal fade" id="<?= $row->p_id ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><?= $row->p_name ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?= $row->p_description ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Schließen</button>
      </div>
    </div>
  </div>
</div>
<?php } ?>
</div>

<!--FaQ-->
<div id="faq" class="container py-5">
  <h2 class="fw-bold font-luks">Fragen und Antworten</h2>
<?php
$ergebnis = mysqli_query($db, "SELECT * from faq");
while($row = mysqli_fetch_object($ergebnis))
{ ?>
<div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $row->f_id ?>" aria-expanded="true" aria-controls="<?= $row->f_id ?>">
        <?= $row-> f_question ?>
      </button>
    </h2>
    <div id="<?= $row->f_id ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <?= $row->f_answer ?>
      </div>
    </div>
  </div>
</div><br>
<?php } ?>
</div>

<!--Contact-->
<div id="contact" class="container py-5">
  <h2 class="fw-bold font-luks mb-3">Kontakt</h2>

  <?php if (isset($_GET['sent'])) { ?>
    <div class="alert alert-success">Deine Nachricht wurde versendet</div>
  <?php } elseif (isset($_GET['error'])) { ?>
    <div class="alert alert-danger">Bitte füll alle Felder aus</div>
  <?php } ?>

  <form action="contact.php" method="post">
    <div class="mb-3">
      <label for="name" class="form-label">Name</label>
      <input type="text" class="form-control" id="name" name="name" maxlength="100" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">E-Mail</label>
      <input type="email" class="form-control" id="email" name="email" maxlength="255" required>
    </div>
    <div class="mb-3">
      <label for="message" class="form-label">Nachricht</label>
      <textarea class="form-control" id="message" name="message" rows="5" maxlength="2000" required></textarea>
    </div>

    <!-- Honeypot: invisible for humans, bots fill it in -->
    <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">

    <button type="submit" class="btn btn-primary">Senden</button>
  </form>
</div>

<script type="module" src="assets/main.js"></script>
</body>
</html>