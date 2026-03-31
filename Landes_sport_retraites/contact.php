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

  <h3>Contactez-nous!</h3>
  <div>Vous voulez nous rejoindre dans l'aventure? Vous avez une question? Contactez nous ici.</div>
  <form method="Post" action="action.php">
  <div class="mb-3">
    <label for="InputName" class="form-label">Nom :</label>
    <input type="text" class="form-control" id="InputName" name="InputName">
  </div>
  <div class="mb-3">
    <label for="InputSurname" class="form-label">Prénom :</label>
    <input type="text" class="form-control" id="InputSurname"name="InputSurname">
  </div>
  <div class="mb-3">
    <label for="InputEmail" class="form-label">Adresse Mail :</label>
    <input type="email" class="form-control" id="InputEmail1"name="InputEmail">
  </div>
  <div class="mb-3">
    <label for="InputSubject" class="form-label">Sujet</label>
    <input type="text" class="form-control" id="InputSubject"name="InputSubject">
  </div>
  <div class="mb-3">
    <label for="InputMsg" class="form-label">Inscrivez votre message ici!</label>
    <textarea class="form-control" id="InputMsg"name="InputMsg"> </textarea>

  </div>
  <button type="submit" class="btn btn-primary" name="btn_add">Envoyer!</button>
</form>
  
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