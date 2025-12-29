const IMGPATH = "https://image.tmdb.org/t/p/w1280";
const APIKEY='4b650c5c03a78bfdd5a3f9e52e5f44ce';

const popularAPI='https://api.themoviedb.org/3/movie/popular?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce'
const movieplaying='https://api.themoviedb.org/3/movie/now_playing?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce'

const moivediv=document.getElementById('movieid');
const movieplayingdiv=document.getElementById('movieplaying');

const topratedAPItv='https://api.themoviedb.org/3/tv/top_rated?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce';
const TVtoprateddiv =document.getElementById('toprated');

const movieupcommingAPI='https://api.themoviedb.org/3/movie/upcoming?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce';
const movieupcommingdiv=document.getElementById('upcomming');

const SEARCHAPI ='https://api.themoviedb.org/3/search/movie?&api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce&query=';
const searchdiv=document.getElementById('searchid');


document.querySelector("#search").addEventListener("keyup",function (event) {
    //   console.log(event.target.value);
        if (event.target.value != "") {
            document.querySelector('.containermovie').innerHTML='';
            searchmovie(event.target.value)
        }else{
            searchdiv.innerHTML='';
        }
})

 function handleGenres(){
   const genre= document.getElementById('genres');
   let val=genre.value;
   console.log(val);
     async function getMoviesByGenre(genreId) {
    const response = await fetch(`https://api.themoviedb.org/3/discover/movie?api_key=${APIKEY}&with_genres=${genreId}&language=en-US`);
    const data = await response.json(); 
    console.log(data);
    if (data) {
        // searchmovie();
        document.querySelector('.containermovie').innerHTML='';
        showsearchmovie(data.results)
    }else{
        searchdiv.innerHTML='';
    }
}
getMoviesByGenre(val);
 }


// async function searchmovie(name){
//    const res=await fetch(SEARCHAPI+name);
//    const data= await res.json();
// //    console.log(data);
//    showsearchmovie(data.results);
// }
let controller; // Declare controller in a higher scope if you need to abort from outside the function

async function searchmovie(name) {
    // Abort any ongoing request
    if (controller) {
        controller.abort();
    }

    // Create a new controller for this request
    controller = new AbortController();
    const signal = controller.signal;

    try {
        const res = await fetch(SEARCHAPI + name, { signal });
        const data = await res.json();
        // console.log(data);
        showsearchmovie(data.results);
    } catch (error) {
        if (error.name === 'AbortError') {
            console.log('Fetch aborted');
        } else {
            console.error('Fetch error:', error);
        }
    }
}


function showsearchmovie(moviedata){
{/* <img  */}
    searchdiv.innerHTML='';

    moviedata.forEach(ele=>{
        let imgp;
        if(ele.poster_path===null){
            // imgp='imge.png'
            imgp='https://cdn.pixabay.com/photo/2020/06/04/05/07/florida-5257191_640.png'
        }else{
            imgp = IMGPATH + ele.poster_path;
        }  
        const newdiv = document.createElement('div');
        newdiv.classList.add('movie-container');
        newdiv.innerHTML = `
        <img src="${imgp}" alt="${ele.title}"></img>
        `;
        newdiv.addEventListener('click', function() {
            // Call a function and pass the movie ID
            handleMovieClick(ele.id);
        });
        // newdiv.innerHTML="hyy";
       searchdiv.appendChild(newdiv);
    // searchdiv.innerHTML='hgrer';
    })
}

async function playingmovies(){
    const res=await fetch(movieplaying);
    const data=await res.json();
    // console.log(data.results);
    showPlayingMovie(data.results);
}
{/* <a href="moviedetails.html"></a> */}
function showPlayingMovie(moviedata){
  moviedata.forEach(ele=>{
    let imgp;
        if(ele.poster_path===null){
            imgp='imge.png'
        }else{
            imgp = IMGPATH + ele.poster_path;
        }  
    const newdiv = document.createElement('div');
    newdiv.classList.add('movie-container');
    newdiv.innerHTML = `
    <img src="${imgp}" alt="${ele.title}">
    `;
    newdiv.addEventListener('click', function() {
        // Call a function and pass the movie ID
        handleMovieClick(ele.id);
    });
   
    // newdiv.innerHTML="hyy";
    movieplayingdiv.appendChild(newdiv);
  })
}
playingmovies();



async function popularMovie(){
    const res=await fetch(popularAPI);
    const data= await res.json();
    showmovieData(data.results)
    // console.log(data.results);
}
popularMovie();

function showmovieData(moviedata){
    // moivediv.innerHTML='';
    moviedata.forEach(ele => {
        let imgp;
        if(ele.poster_path===null){
            // imgp='imge.png';
            imgp='https://cdn.pixabay.com/photo/2020/06/04/05/07/florida-5257191_640.png'
        }else{
            imgp = IMGPATH + ele.poster_path;
        }  
        // console.log(element.id);
        // console.log(imgp);
        const newdiv = document.createElement('div');
        newdiv.classList.add('movie-container');
        newdiv.id=ele.id;
        newdiv.innerHTML = `
           
    <img src="${imgp}" alt="${ele.title}">
        `;
        newdiv.addEventListener('click', function() {
            // Call a function and pass the movie ID
            handleMovieClick(ele.id);
        });
        // newdiv.innerHTML="hyy";
        moivediv.appendChild(newdiv);
    });      
}


async function topRatedtv(){
    const res=await fetch(topratedAPItv);
    const data=await res.json();
    // console.log(data.results);
    showToprated(data.results);
}
function showToprated(showdata){
    // console.log(showdata);
    showdata.forEach(ele=>{
        let imgp=IMGPATH+ele.poster_path;
        const newdiv=document.createElement('div');
        newdiv.classList.add('movie-container');
        newdiv.innerHTML = ` <img src="${imgp}" alt="${ele.name}"></img>`
    
        newdiv.addEventListener('click', function() {
            handleShowsClick(ele.id);
        });
        TVtoprateddiv.appendChild(newdiv)
    })
}
topRatedtv();


 async function upcoming(){
       const res=await fetch(movieupcommingAPI);
       const data=await res.json();
       showUpcommingmovie(data.results)
 }
 function showUpcommingmovie(moviedata){
    moviedata.forEach(ele => {
        let imgp;
        if(ele.poster_path===null){
            imgp='imge.png'
        }else{
            imgp = IMGPATH + ele.poster_path;
        }  
        // console.log(imgp);
        const newdiv = document.createElement('div');
        newdiv.classList.add('movie-container');
        newdiv.innerHTML = `   
      <img src="${imgp}" alt="${ele.title}">
        `;
        newdiv.addEventListener('click', function() {
            // Call a function and pass the movie ID
            handleMovieClick(ele.id);
        });
      movieupcommingdiv.appendChild(newdiv);
    });   
 }
 upcoming();