<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills and Favorites</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

</head>
<style>
    
    h1{
        color: #1B4965;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

</style>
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
    <h1 style="margin-top: 20px;">Skills and Favorites Page</h1>
    
    <section class="row">
            <h1>Skills</h1>
            <ul>
                <li>HTML</li>
                <li>CSS</li>
                <li>JavaScript</li>
                <li>PHP</li>
                <li>Laravel Framework(Basics pa lang)</li>
            </ul>
    </section>
    <section class="row">
        <h1>Favorites</h1>
        <h2><em>Not related to my studies</em></h2>
        <ul>
            <li>Favorite Color: Blue</li>
            <li>Favorite Food: Fries</li>
            <li>Favorite Show: Stranger Things</li>
            <li>Favorite Book: All The Light We Cannot See by Anthony Doerr</li>
            <li>Favorite Hobby: Drawing and Reading</li>
        </ul>
    </section>              
</body>
</html>