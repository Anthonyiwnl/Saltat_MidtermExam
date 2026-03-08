<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Anthony Saltat Portfolio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#0f0f0f;
color:white;
}

.card{
background:#1c1c1c;
color:white;
border:none;
}

.navbar{
background:#111;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="/">My Portfolio</a>

<div>

<a class="nav-link d-inline text-white" href="/">Home</a>
<a class="nav-link d-inline text-white" href="/skills">Skills</a>
<a class="nav-link d-inline text-white" href="/projects">Projects</a>
<a class="nav-link d-inline text-white" href="/experience">Experience</a>
<a class="nav-link d-inline text-white" href="/contact">Contact</a>

</div>

</div>

</nav>

<div class="container mt-5">

@yield('content')

</div>

</body>
</html>