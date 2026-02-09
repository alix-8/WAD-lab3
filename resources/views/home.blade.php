
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="/home"><h2 class="logo">My Portfolio</h2></a>

            <ul class="nav-links">
                <li><a href="/home">Home</a></li>
                <li><a href="/skillsfavs">Skills</a></li>
                <li><a href="/about">About</a></li>
            </ul>
        </div>
    </nav>

    <section class="welcome">
        <h1>Website Portfolio</h1>
        
        <p><b><em>Website Application Development - Laboratory 3</em></b></p>
        <p class="greet">Welcome to my portfolio website!</p>
    </section>

    <section class="columns">
        <a href="/about" class="column1">
            <h2>About Me</h2>
            <h3>(click to go to About Page)</h3>
            <img src="image.png" alt="profile picture" width="400px">
            <p>Name: Alexandrian O. Bon</p>
            <p>Course: BSIS-2</p>
            <p>Visit 'About' page to see more!</p>
        </a>

        <section class="column2">
            <a href="/skillsfavs" class="row1">
                <h2>Skills</h2>
                <h3>(click to see skills)</h3>
            </a>

            <a href="/skillsfavs" class="row2">
                <h2>Favorites</h2>
                <h3>(click to see favorites)</h3>
            </a>
        </section>
    </section>
    
    
    

</body>
</html>