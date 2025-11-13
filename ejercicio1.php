<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultado</title>
  <link rel="stylesheet" href="styles1.css">
</head>
<body>
<?php
    #CULMINAR LA LÓGICA PARA OBTENER EL DÍA
    $dia= $_GET['cbxdia'];
    $dia_sel="";
    $hora="";
    $prof1="";
    $curso1="";
    $entorno="";
    $ambiente="";
    switch($dia){
        case 1:
            $dia_sel="Lunes";
            $hora="1:30 - 5:30";
            $prof1="Luigui Victor Colque Carcausto";
            $curso1="BACKEND DEVELOPER WEB - LAB";
            $entorno="Presencial";
            $ambiente="Aula 204";
        break;
        case 2:
            $dia_sel="Martes";
            $hora="1:30 - 5:30";
            $prof1="Luigui Victor Colque Carcausto";
            $curso1="BACKEND DEVELOPER WEB - LAB";
            $entorno="Presencial";
            $ambiente="Aula 204";
        break;
        case 3:
            $dia_sel="Miéroles";
            $hora="4:30 - 6:00";
            $prof1="Joselin Mamani Bellido";
            $curso1="TECNICAS DE LA COMUNICACIÓN";
            $entorno="Virtual";
            $ambiente="Microsoft Teams";
        break;
        case 4:
            $dia_sel="Jueves";
            $hora="1:30 - 5:30";
            $prof1="Jesús Romero Villanueva";
            $curso1="BACKEND DEVELOPER WEB - TEC";
            $entorno="Presencial";
            $ambiente="Aula 307";
        break;
        case 5:
            $dia_sel="Viernes";
            $hora="---";
            $prof1="Docente no asignado";
            $curso1="---";
            $entorno="---";
            $ambiente="---";
        break;
    }
        
?>
<h1>
    Horario: <?=$dia_sel?>
</h1>
<hr color='red'>
<table border="1">
    <tr>
        <th>Hora</th>
        <th>Docente</th>
        <th>Curso</th>
        <th>Entorno</th>
        <th>Ambiente</th>
    </tr>
    <tr>
        <td><?=$hora?></td>
        <td> <?=$prof1?> </td>
        <td> <?=$curso1?> </td>
        <td><?=$entorno?></td>
        <td><?=$ambiente?></td>
    </tr>
</table>

