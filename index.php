<?php
require __DIR__ . '/includes/db.php';

$birthday = '2010-07-01';
$age = (new DateTime($birthday))->diff(new DateTime())->y;

function e($text) {
  return htmlspecialchars($text ?? '');
}
?>
<!DOCTYPE html>
<html lang="de" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Luks – Homepage</title>
  <link rel="icon" href="img/logo.png">
  <link rel="stylesheet" href="assets/main.css">
</head>
<body>

<!--Navigation-->
<nav class="navbar navbar-expand-lg pill-nav shadow-lg">
  <div class="navbar-nav">
    <a class="nav-link" href="#about">Über mich</a>
    <a class="nav-link" href="#projects">Projekte</a>
    <a class="nav-link" href="#faq">FAQ</a>
    <a class="nav-link" href="#contact">Kontakt</a>
  </div>
</nav>

<!--Carousel-->
<div id="carouselFade" class="carousel slide carousel-fade mt-4" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/carousel/yt.png" class="d-block w-100" alt="~/youtube">
    </div>
    <div class="carousel-item">
      <img src="img/carousel/tv.png" class="d-block w-100" alt="~/twitch">
    </div>
    <div class="carousel-item">
      <img src="img/carousel/vfx.png" class="d-block w-100" alt="~/vfx">
    </div>
    <div class="carousel-item">
      <img src="img/carousel/cd.png" class="d-block w-100" alt="~/coding">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Zurück</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselFade" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Weiter</span>
  </button>
</div>

<!--About-->
<div id="about" class="container py-5 font-luks">
  <h2 class="fw-bold">Über mich</h2>
  <p>Hi, ich bin Luks (oder halt mein echter Name: Lukas)!</p>
  <p>Eigentlich habe ich keine Ahnung, was genau ich hier hinschreiben soll, aber ein paar Sachen gibt es schon:</p>
  <p>Ich schneide Videos, bastle an VFX, mache YouTube-Videos und streame auf Twitch. Wenn ich nicht gerade cutte, code ich: Websites, Tools oder kleine Spiele :)</p>
  <p>Hier findest du meine Projekte. Viel Spaß beim Durchschauen &gt;.&lt;</p>
</div>

<!--Projects-->
<div id="projects" class="container">
  <h2 class="fw-bold font-luks mb-3">Meine Projekte</h2>

  <!--Projects_Filter-->
  <div class="dropdown mb-4">
    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
      Filter
    </button>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="index.php#projects">Filter entfernen</a></li>
      <?php
      $result = mysqli_query($db, "SELECT * FROM types");
      while ($row = mysqli_fetch_object($result)) {
      ?>
        <li><a class="dropdown-item" href="index.php?type=<?= (int)$row->t_id ?>#projects"><?= e($row->t_name) ?></a></li>
      <?php } ?>
    </ul>
  </div>

  <!--Projects_Cards-->
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
  <?php
  if (isset($_GET['type'])) {
    $type = (int)$_GET['type'];
    $result = mysqli_query($db, "SELECT * FROM projects WHERE p_type = $type");
  } else {
    $result = mysqli_query($db, "SELECT * FROM projects");
  }
  while ($row = mysqli_fetch_object($result)) {
    $image = "img/cards/$row->p_id.png";
    if (!file_exists($image)) {
      $image = "img/cards/not_found.png";
    }
  ?>
    <div class="col">
      <div class="card h-100">
        <img src="<?= $image ?>" class="card-img-top" alt="<?= e($row->p_name) ?>">
        <div class="card-body">
          <h5 class="card-title"><?= e($row->p_name) ?></h5>
          <p class="card-text"><?= e($row->p_note) ?></p>
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#project-<?= (int)$row->p_id ?>">Mehr Informationen</button>
        </div>
      </div>
    </div>
  <?php } ?>
  </div>
</div>

<!--Modals-->
<?php
$result = mysqli_query($db, "SELECT * FROM projects");
while ($row = mysqli_fetch_object($result)) {
?>
<div class="modal fade" id="project-<?= (int)$row->p_id ?>" tabindex="-1" aria-labelledby="project-<?= (int)$row->p_id ?>-title" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project-<?= (int)$row->p_id ?>-title"><?= e($row->p_name) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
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

<!--FAQ-->
<div id="faq" class="container py-5">
  <h2 class="fw-bold font-luks mb-3">Fragen und Antworten</h2>
  <div class="accordion" id="faqAccordion">
  <?php
  $result = mysqli_query($db, "SELECT * FROM faq");
  while ($row = mysqli_fetch_object($result)) {
    $answer = str_replace('{alter}', $age, e($row->f_answer));
  ?>
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?= (int)$row->f_id ?>" aria-expanded="false" aria-controls="faq-<?= (int)$row->f_id ?>">
          <?= e($row->f_question) ?>
        </button>
      </h2>
      <div id="faq-<?= (int)$row->f_id ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          <?= $answer ?>
        </div>
      </div>
    </div>
  <?php } ?>
  </div>
</div>

<!--Contact-->
<div id="contact" class="container pb-5">
  <h2 class="fw-bold font-luks mb-3">Kontakt</h2>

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

    <!--Honeypot-->
    <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">

    <button type="submit" class="btn btn-primary">Senden</button>
  </form>
</div>

<script type="module" src="assets/main.js"></script>
</body>
</html>
