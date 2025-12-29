<?php
session_start();
include('connection.php');
$session= $_SESSION['UserId'];
$Unnn= $_SESSION['Uname'];
// echo $Unnn;

if(!$session){
    header('location:login.php');
}
// error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"  />
    <link rel="stylesheet" href="mainstyle.css"></link>
  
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
            <div>
    <select id="genres" name="genres" onchange="handleGenres()">
    <option value="">Select a genre</option>
        <option value="28">Action</option>
        <option value="12">Adventure</option>
        <option value="16">Animation</option>
        <option value="35">Comedy</option>
        <option value="80">Crime</option>
        <option value="99">Documentary</option>
        <option value="18">Drama</option>
        <option value="10751">Family</option>
        <option value="14">Fantasy</option>
        <option value="36">History</option>
        <option value="27">Horror</option>
        <option value="10402">Music</option>
        <option value="9648">Mystery</option>
        <option value="10749">Romance</option>
        <option value="878">Science Fiction</option>
        <option value="10770">TV Movie</option>
        <option value="53">Thriller</option>
        <option value="10752">War</option>
        <option value="37">Western</option>
    </select>
            </div>
            <div class="navbar-links">
                <a href="home.php">Home</a>
                <a href="shows.php">TV Shows</a>
                <a href="movies.php">Movies</a>
                <a href="watchlist.php">My List</a>
                <!-- <a href="logout.php">Log Out</a> -->
            </div>
            <div class="dropdown">
        <button class="dropdown-button" onclick="toggleDropdown()">
          <img src="https://i.pravatar.cc/48?u=<?php echo $session?>" alt="Profile Picture">
          <!-- <span>Pranav Kumar</span> -->
          
           
        </button>
        <div class="dropdown-content" id="dropdownContent">
          <div class="account-section">
          <img src="https://i.pravatar.cc/48?u=<?php echo $session?>" alt="Profile Picture">
            <div>
              <!-- <span>name</span> -->
              <span><?php echo $_SESSION['UserId']?></span>
              <span><?php echo $_SESSION['email']?></span>
            </div>
          </div>
          <!-- <?php $session ?> -->
          <a href="#"><?php echo $_SESSION['Uname'] . ' ' . $_SESSION['Lname']; ?></a>
          <a href='update.php?userID= <?php echo $session ?>'>Update</a>
          <a href="logout.php">Log Out</a>
        </div>
        </div>
    </nav>
   

    <div class="containermovie" ></div>
   
    <div id="searchid" class="movie-scroller"></div>
    
    <h1>popular movie</h1>
    <div id="movieid" class="movie-scroller"></div> 

    <h1>Top Rated TV shows</h1>
    <div id="toprated" class="movie-scroller"></div>


    <h1>Up Comming</h1>
    <div id="upcomming" class="movie-scroller"></div>


    <script src="script.js"></script>
    <script src="dropDown.js"></script>
    <script>
        let  movname='';
       
        // const IMGPATH = "https://image.tmdb.org/t/p/w1280";
        const idres=document.querySelector('.containermovie');
      
        async function  handleMovieClick(movieid){
            
          // console.log(movieid);
         const res=await fetch(`https://api.themoviedb.org/3/movie/${movieid}?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce`);
         const data= await res.json();
      //  console.log(data);
       document.title=data.title;
        let hrs=Math.floor((data.runtime)/60);
        let min=(data.runtime)%60;
         idres.innerHTML=`
           <div class="movie-container">
            <div class="poster">
                <img src="${IMGPATH+data.poster_path}">
            </div>
            <div class="details">
                <h1>${data.title}</h1>
               
              
                <p class="release-date">${data.release_date}</p>
                <p class="genres">${data.genres.map(genre => genre.name).join(', ')}</p>
                <p class="duration">${hrs}hr ${min}m</p>
               <div id="trailer"></div>
                <div class="icon-buttons">
                   
                    <button  id="addtolistbtnMovie" class="icon-button">
                     <i class="fas fa-bookmark"></i>
                    </<button>
                    <button id="WatchMovieTrailer" class="icon-button" >
                        <i class="fas fa-play"></i>
                    </button>
                </div>
                   <p class="tagline">${data.tagline}</p>
               
                <div class="overview">
                    <h2>Overview</h2>
                    <p>${data.overview}</p>
                </div>
                <div class="credits">
                    <p><strong>Kelsey Mann</strong>, Director, Story</p>
                    <p><strong>Meg LeFauve</strong>, Screenplay, Story</p>
                    <p><strong>Dave Holstein</strong>, Screenplay</p>
                </div>
            </div>
        </div>`
      addtolistbtnMovie.addEventListener('click', function() {
        handleMovieAddtolist(movieid);
      })
     
      WatchMovieTrailer.addEventListener('click',function(){
        // alert('Trailer okkkk!') loadYouTubeAPI(data.title)
        // alert('okkkkk');
        const trailer=document.getElementById('trailer');
          if (trailer.innerHTML === '') {
            loadYouTubeAPI(data.title)
  ;
} else {
    trailer.innerHTML = '';
}

        })
      
    }
 
async function handleShowsClick(showId) {
    // Print the movie ID to the console
    const im="https://image.tmdb.org/t/p/w500"
    console.log(showId);
   const showAPI=`https://api.themoviedb.org/3/tv/${showId}?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce`
    
   const res=await fetch(showAPI);
    const data=await res.json();
    // console.log(data);
    document.title=data.name;
    idres.innerHTML=`
         <div class="movie-container">
            <div class="poster">
                <img src="${im+data.poster_path}">
            </div>
            <div class="details">
                <h1>${data.name}</h1>
               
                <p class="release-date">${data.first_air_date}</p>
                <p class="genres">${data.genres.map(genre => genre.name).join(', ')}</p>
         
               <div id="trailer"></div>
                <div class="icon-buttons">
                    <button class="icon-button" onclick="alert('Added to favorites!')">
                        <i class="fas fa-heart"></i>
                    </button>
                    <button  id="addtolistbtnTV" class="icon-button">
                     <i class="fas fa-bookmark"></i>
                    </<button>
                    <button id="WatchShowTrailer" class="icon-button" >
                        <i class="fas fa-play"></i>
                    </button>
                </div>
                   <p class="tagline">${data.tagline}</p>
               
                <div class="overview">
                    <h2>Overview</h2>
                    <p>${data.overview}</p>
                </div>
                <div class="credits">
                    <p><strong>Kelsey Mann</strong>, Director, Story</p>
                    <p><strong>Meg LeFauve</strong>, Screenplay, Story</p>
                    <p><strong>Dave Holstein</strong>, Screenplay</p>
                </div>
            </div>
        </div>`
      addtolistbtnTV.addEventListener('click', function() {
        handleTVAddtolist(showId);
      })
      WatchShowTrailer.addEventListener('click',function(){
       console.log("okkkkk");
        const trailer=document.getElementById('trailer');
          if (trailer.innerHTML === '') {
            loadYouTubeAPI(data.name);
       } else {
       trailer.innerHTML = '';
       }
})
    
}
 
 </script>
    <script src="funMovieAddtolist.js"></script>
    <script src="funhandleTVlist.js"></script>
    <script src="ytfetchdata.js"></script>
</body>
<?php include('footer.php');?>
</html>