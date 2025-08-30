<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto CRUD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

<nav>
  <div class="nav-wrapper">
    <a href="<?= base_url() ?>" class="brand-logo" style="padding-left: 20px;">Mi Proyecto</a>
    <ul id="nav-mobile" class="right hide-on-med-and-down">
      <li><a href="<?= base_url('alumnos') ?>">Alumnos</a></li>
      <li><a href="<?= base_url('cursos') ?>">Cursos</a></li>
    </ul>
  </div>
</nav>

<main class="container" style="margin-top: 20px;">