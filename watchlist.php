<?php
session_start();
include('connection.php');
$session=$_SESSION['UserId'];
if(!$session){
    header('location:login.php');
}
// error_reporting(0);
// echo $_SESSION['Uname'];
$moviedb=$_SESSION['movieid'];
$tvdb=$_SESSION['tvid'];

$query = "SELECT * FROM $moviedb";
$data = mysqli_query($con, $query);

$result = [];
while ($row = mysqli_fetch_assoc($data)) {
    $result[] = $row;
}

$query1 = "SELECT * FROM $tvdb";
$data1 = mysqli_query($con, $query1);

$result1 = [];
while ($row = mysqli_fetch_assoc($data1)) {
    $result1[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WATCH LIST</title>
    <style> 
        body {
            font-family: Arial, sans-serif;
            background-color: #2c2c54;
            color: #000;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 100px; /* For spacing below fixed navbar */
            margin: 0;
        }
        /* nav bar  */
        .navbar {
            background-color: #000000;
            padding: 10px 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .container1 {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-logo img {
            height: 50px;
        }

        .navbar-search input {
            padding: 8px;
            border-radius: 4px;
            border: none;
            outline: none;
        }

        #genres {
            padding: 8px;
            border-radius: 4px;
            border: none;
            background-color: #333333;
            color: #ffffff;
            outline: none;
            margin-left: 20px;
        }

        .navbar-links a {
            color: #ffffff;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px;
            border-radius: 4px;
        }

        .navbar-links a:hover {
            background-color: #333333;
        }

        .navbar-links a:last-child {
            margin-right: 0;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-button {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 10px;
            color: white;
        }

        .dropdown-button img {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #333;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            border-radius: 5px;
            overflow: hidden;
            right: 0;
            min-width: 200px;
            z-index: 1;
        }

        .dropdown-content a, .dropdown-content div {
            color: white;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover, .dropdown-content div:hover {
            background-color: #575757;
        }

        .dropdown-content .account-section {
            display: flex;
            align-items: center;
        }

        .dropdown-content .account-section img {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .dropdown-content .account-section div {
            display: flex;
            flex-direction: column;
        }

        .dropdown-content .account-section div span {
            font-size: 14px;
            margin: 2px 0;
        }

        .watchlist-item {
            display: flex;
            align-items: center;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 15px 0;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .watchlist-item:hover {
            transform: scale(1.02);
        }

        .watchlist-item img {
            width: 150px;
            height: 200px;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .watchlist-item-details {
            flex: 1;
            padding: 15px;
        }

        .watchlist-item-title {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .watch-button, .remove-button {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .watch-button {
            background-color: #007BFF;
            color: white;
        }

        .watch-button:hover {
            background-color: #0056b3;
        }

        .remove-button {
            background-color: #dc3545;
            color: white;
        }

        .remove-button:hover {
            background-color: #c82333;
        }

        .section {
            max-width: 900px;
            width: 90%;
            margin: 20px auto;
            padding: 20px;
            background-color: #000;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .section h2 {
            text-align: center;
            color: #5a67d8;
            margin-bottom: 20px;
            border-bottom: 2px solid #5a67d8;
            padding-bottom: 10px;
        }

        .item-content p {
            margin: 5px 0;
        }

        .item-content p span {
            color: #4a5568;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .watchlist-item {
                flex-direction: column;
                align-items: center;
            }
            .watchlist-item img {
                width: 100%;
                height: auto;
                border-radius: 10px 10px 0 0;
            }
            .item-content {
                max-width: 100%;
            }
        }
    </style> 
</head>

<body>
<nav class="navbar">
    <div class="container1">
        <div class="navbar-logo">
            <img src="https://cdn.pixabay.com/photo/2023/01/12/04/36/cinema-7713265_640.png" alt="Logo">
        </div>
        <div class="navbar-search">
            <input type="text" id="search" autofocus autocomplete="off" placeholder="Search...">
        </div>
        <div class="navbar-links">
            <a href="home.php">Home</a>
            <a href="shows.php">TV Shows</a>
            <a href="movies.php">Movies</a>
            <a href="watchlist.php">My List</a>
        </div>
        <div class="dropdown">
            <button class="dropdown-button" onclick="toggleDropdown()">
                <img src="https://i.pravatar.cc/48?u=<?php echo $session?>" alt="Profile Picture">
            </button>
            <div class="dropdown-content" id="dropdownContent">
                <div class="account-section">
                    <img src="https://i.pravatar.cc/48?u=<?php echo $session?>" alt="Profile Picture">
                    <div>
                        <span><?php echo $_SESSION['UserId']?></span>
                        <span><?php echo $_SESSION['email'] ?></span>
                    </div>
                </div>
                <a href="#"><?php echo $_SESSION['Uname'] . ' ' . $_SESSION['Lname']; ?></a>
                <a href='update.php?userID= <?php echo $session ?>'>Update</a>
                <a href="logout.php">Log Out</a>
            </div>
        </div>
    </div>
</nav>
<!-- <h2>Movies</h2> -->
<div class="section" id="movies"> </div>

<div class="section" id="tvshows"></div>
  
  
</div>
</body>
</html>




<script src="dropDown.js"></script>
<script>
  const aa = document.getElementById('movies');
  const bb=document.getElementById('tvshows')
    const IMGPATH = "https://image.tmdb.org/t/p/w1280";
    const IMGPATHTV="https://image.tmdb.org/t/p/w500"
    const APIKEY='4b650c5c03a78bfdd5a3f9e52e5f44ce';
    var movieData = <?php echo json_encode($result); ?>;
    let tvData=<?php echo json_encode($result1); ?>;
    // console.log(movieData.length);
    // console.log(tvData.length);

    if(!(movieData.length ||tvData.length )){
        alert(" Add Movie OR TvShows");
        // console.log("hyyyy");
    }
    movieData.forEach(ids => handleMovieClick(ids.id));
    tvData.forEach(ids=>handleTvClick(ids.id));

    async function handleMovieClick(movieid) {
        try {
            const res = await fetch(`https://api.themoviedb.org/3/movie/${movieid}?api_key=${APIKEY}`);
            const data = await res.json();
            console.log(data);
            showsmovie(data);
        } catch (error) {
            console.error('Error fetching movie data:', error);
        }
    }
   
    async function handleTvClick(tvid){
        try {
            const res = await fetch(`https://api.themoviedb.org/3/tv/${tvid}?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce`);
            const data = await res.json();
            // console.log(data);
            showstv(data);
        } catch (error) {
            console.error('Error fetching movie data:', error);
        }
    }

    function showsmovie(mdata) {
        console.log(mdata);
        let img = IMGPATH + mdata.poster_path;
     
        let movieHTML = `
       
    <div class="watchlist-item" id="movie1">
        <img src="${img}" alt="${mdata.title}">
        <div class="watchlist-item-details">
            <div class="item-content">
                <h3>${mdata.title}</h3>
                <p><strong>Genre:</strong> <span>${mdata.genres.map(genre => genre.name).join(', ')}</span></p>
                <p><strong>Release:</strong> <span>${mdata.release_date}</span></p>
                <p><strong>Rating:</strong> <span>⭐${Math.floor(mdata.vote_average)}</span></p>
                <p><strong>Tagline :</strong> <span>${mdata.tagline}</span></p>
            </div>
            <button class="watch-button">Watch</button>
            <a href="remove.php?id=${mdata.id}"  class="remove-button"> Remove</a>
        </div>
        `;
        aa.innerHTML += movieHTML;
        
    }
    function showstv(data){
        // console.log(data);
        let img = IMGPATHTV + data.poster_path;
        let showHTML = `
           <div class="watchlist-item" id="movie1">
        <img src="${img}" alt="${data.name}">
        <div class="watchlist-item-details">
            <div class="item-content">
                <h3>${data.name}</h3>
                <p><strong>Genre:</strong> <span>${data.genres.map(genre => genre.name).join(', ')}</span></p>
                <p><strong>Release:</strong> <span>${data.release_date}</span></p>
                <p><strong>Rating:</strong> <span>⭐${Math.floor(data.vote_average)}</span></p>
                <p><strong>Tagline :</strong> <span>${data.tagline}</span></p>
            </div>
            <button class="watch-button">Watch</button>
   
            <a href="showsremove.php?id=${data.id}"  class="remove-button"> Remove</a>
        </div>
        `;
        bb.innerHTML += showHTML
    }
   

</script>