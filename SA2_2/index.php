<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Volume of Shapes</title>

  <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

  <h1>Volume of Shapes</h1>
  

  <table>

    <thead>
      <tr>
        <th>Values</th>
        <th>Formula</th>
        <th>Answer</th>
      </tr>
    </thead>

    <tbody>

      <?php

        function cubeVolume($s){
          return $s ** 3;
        }

        function rectangularPrismVolume($l, $w, $h){
          return $l * $w * $h;
        }

        function cylinderVolume($r, $h){
          return pi() * ($r ** 2) * $h;
        }

        function coneVolume($r, $h){
          return (1/3) * pi() * ($r ** 2) * $h;
        }

        function sphereVolume($r){
          return (4/3) * pi() * ($r ** 3);
        }

        function pyramidVolume($l, $w, $h){
          return (1/3) * $l * $w * $h;
        }

        $examples = [

          ["s = 5", "V = s³", cubeVolume(5)],

          ["l = 4, w = 3, h = 2",
           "V = l × w × h",
           rectangularPrismVolume(4,3,2)],

          ["r = 3, h = 10",
           "V = πr²h",
           round(cylinderVolume(3,10), 2)],

          ["r = 3, h = 7",
           "V = ⅓πr²h",
           round(coneVolume(3,7), 2)],

          ["r = 6",
           "V = ⁴⁄₃πr³",
           round(sphereVolume(6), 2)],

          ["l = 6, w = 4, h = 9",
           "V = ⅓lwh",
           round(pyramidVolume(6,4,9), 2)]

        ];

        foreach($examples as $ex){

          echo "<tr>";

          echo "<td>{$ex[0]}</td>";

          echo "<td class='formula'>{$ex[1]}</td>";

          echo "<td class='answer'>{$ex[2]}</td>";

          echo "</tr>";

        }

      ?>

    </tbody>

  </table>

</div>

</body>
</html>