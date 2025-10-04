<!DOCTYPE html>
<html lang="en">
<head>
<title>Let Me Introduce</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {
  box-sizing: border-box;
}
body {
  font-family: Arial, Helvetica, sans-serif;
}
header {
  background-color: #C39898;
  padding: 30px;
  text-align: center;
  font-size: 35px;
  color: white;
}
nav {
  float: left;
  width: 20%;
  height: 400px; 
  background: #939185;
  padding: 20px;
}
nav ul {
  margin bottom: 5%;
  list-style-type: circle;
  padding: 20;
  color: white;
}
a:link {
  color: white;
  text-decoration: none;
}
a:visited {
  color: white;
  text-decoration: underline;
}
a:hover {
  color: lavender;
  text-decoration: underline
}
a:active {
  color: violet;
}
article {
  float: left;
  padding: 20px;
  width: 80%;
  background-color: white;
  height: 400px; 
}
section::after {
  content: "";
  display: table;
  clear: both;
}

footer {
  background-color: #2F3645;
  padding: 10px;
  padding-top: 20px;
  text-align: center;
  color: white;
  
}
.p{
  margin-top: 100px;
}


@media (max-width: 600px) {
  nav, article {
    width: 100%;
    height: auto;
  }
}
</style>
</head>
<body>

<header>
  <h2>London..Tokyo..Paris</i></h2>
</header>

<section>
  <nav>
    <ul>
      <li><a href="introduction.php?page=london" class="<?php echo ($_GET['page'] ?? '' ) === 'london' ? 'active' : ''; ?>">london</a></li>
      <li><a href="introduction.php?page=tokyo" class="<?php echo ($_GET['page'] ?? '' ) === 'tokyo' ? 'active' : ''; ?>">tokyo</a></li>
      <li><a href="introduction.php?page=paris" class="<?php echo ($_GET['page'] ?? '' ) === 'paris' ? 'active' : ''; ?>">paris</a></li>
    </ul>
  </nav>

  <?php
    if (isset($_GET['page'])){
        $page=$_GET['page'];
        switch ($page){
                case 'london':
                    include 'london.php';
                    break;
                    case 'tokyo':
                        include 'tokyo.php';
                        break;
                        case 'paris':
                            include 'paris.php';
                            break;

        }
    }
    ?>

</body>
</html>

