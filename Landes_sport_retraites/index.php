<!doctype html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">

  <title>Landes sport retraites</title>
</head>

<body>

  <?php
  include "config/config.php";
  ?>
  <div class="d-flex justify-content-between banderole">
    <img src="images/logo.PNG" alt="logo Sport Senior Sante">
    <img class="flex-fill bgImg" src="images/img2.jpg" alt="Nature">
    <img src="images/FFRS.png" alt="logo FFRS">
  </div>

  <nav class="navbar navbar-expand-lg navbar-light bg-light justify-content-around">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-around" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="connection.php">Connexion</a>
          </li>

        </ul>
      </div>
    </div>
  </nav>


  <div class="px-5  bg-secondary">
    <div class="bg-white">
      <h1 class="my-5 pt-3 text-center">Il n'est jamais trop tard pour (re)commencer à faire du sport.</h1>

      <div class="d-flex flex-wrap flex column justify-content-center">
        <div class="border border-dark roubded shadow p-3 mb-5 bg-white rounded box">Créée en 1996, l’association Landes Sports Retraite propose aux seniors la pratique
          d’activités sportives et physiques variées, adaptées à leurs capacités, sans esprit de
          compétition dans un climat d’échanges et de convivialité.</div>
        <div class="border border-dark roubded shadow p-3 mb-5 bg-white rounded box">Bien-être physique, bien-être moral, préservation du capital-santé, maintien du lien social
          sont les principaux bienfaits, pour les seniors, de l'activité physique, sportive et récréative,
          pratiquée régulièrement au sein d'un groupe</div>
        <div class="border border-dark roubded shadow p-3 mb-5 bg-white rounded box">Agréée par le Ministère des Sports, elle vous propose, pour un coût annuel raisonnable, de
          très nombreuses activités que vous pouvez pratiquer en toute liberté, en fonction de vos
          préférences et de vos disponibilités. L'animation est assurée en priorité par des membres
          bénévoles de l'association, formés à cet effet par la Fédération Française de Retraite
          Sportive (FFRS) à laquelle Landes Sports Retraite est affiliée</div>

        <div class="border border-dark roubded shadow p-3 mb-5 bg-white rounded box"> Envie de nous rejoindre?
          La seule condition d'adhésion, avoir plus de 50 ans (sauf dérogations particulières)
          et être retraité(e) ou ne pas exercer d’activité professionnelle à temps plein.
          Vous pourrez progitez de sport tels que la randonnées, le stretching,
          l'aquyagym,la danse, la gymnastique d'entretien, la gymnastique douce,la marche nordique ou bien meme du Yoga!</div>
      </div>
    </div>
  </div>




  <footer class="bg-dark text-white">
    <div class="d-flex justify-content-around align-items-center flex-wrap">
      <div class="d-flex flex-column">
        <div>Association Landes Sports Retraite</div>
        <div>Adresse : 123 Rue des Lilas, 40100 Mont-De-Marsan</div>
        <div>Téléphone : 01-02-03-04-05</div>
        <div>Mail : contact@landessportsretraite40.fr</div>
      </div>
      <div class="d-block">
        <img class="images" src="images/ministere-jeunesse-et-sports.png" alt="ministere de l'education national de la jeunesse et des sports">
        <img class="images" src="images/nouvelle-aquitaine.png" alt="Nouvelle aquitaine">
      </div>
      <div class="d-flex flex-column">
        <div>Agréments/partenaires:</div>
        <div>Fédération Française de Retraite Sportive (FFRS)</div>
        <div> Le département des landes</div>
        <div>La région Nouvelle-Aquitaine</div>
        <div> Le ministère de la Jeunesse et des Sport</div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>

</body>

</html>