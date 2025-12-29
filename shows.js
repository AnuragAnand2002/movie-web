const APIKEY='4b650c5c03a78bfdd5a3f9e52e5f44ce';
const searchshowsdiv=document.getElementById('searchid');
const searchAPI='https://api.themoviedb.org/3/search/tv?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce&query=${searchTerm}';
const IMGPATH='https://image.tmdb.org/t/p/w500'

const popularAPI='https://api.themoviedb.org/3/tv/popular?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce';
const popularshowdiv=document.getElementById('popularshows');

const topratedAPI='https://api.themoviedb.org/3/tv/top_rated?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce';
const toprateddiv =document.getElementById('toprated');

const todayAPI='https://api.themoviedb.org/3/tv/airing_today?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce'
const todayDiv=document.getElementById('Airingtoday');

document.querySelector("#search").addEventListener("keyup",function (event) {
    //   console.log(event.target.value);
        if (event.target.value != "") {
            document.querySelector('.containermovie').innerHTML='';
            searchtvshows(event.target.value)
        }else{
            searchshowsdiv.innerHTML='';
        }
    })

function handleGenres(){
        const genre= document.getElementById('genres');
        let val=genre.value;
        // console.log(val);
        async function getMoviesByGenre(genreId) {
         const response = await fetch(`https://api.themoviedb.org/3/discover/tv?api_key=${APIKEY}&with_genres=${genreId}&language=en-US`);
         const data = await response.json(); 
         console.log(data);
         if (data) {
             // searchmovie();
             document.querySelector('.containermovie').innerHTML='';
             showsearchtvshows(data.results)
         }else{
             searchdiv.innerHTML='';
         }
     }
     getMoviesByGenre(val);
}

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
        const res = await  fetch(`https://api.themoviedb.org/3/search/tv?api_key=4b650c5c03a78bfdd5a3f9e52e5f44ce&query=${showname}`,{ signal });
        const data = await res.json();
        // console.log(data);
        showsearchtvshows(data.results);
    } catch (error) {
        if (error.name === 'AbortError') {
            console.log('Fetch aborted');
        } else {
            console.error('Fetch error:', error);
        }
    }
}


function showsearchtvshows(tvshowdetails){
    console.log(tvshowdetails);
    searchshowsdiv.innerHTML='';
    let imgp;
    tvshowdetails.forEach(ele=>{
       if(ele.poster_path===null){
        //   imgp='imge.png';
        imgp='https://cdn.pixabay.com/photo/2020/06/04/05/07/florida-5257191_640.png'
       }else{
        imgp = IMGPATH + ele.poster_path;
       }
      
        const newdiv = document.createElement('div');
        // var h1 = document.createElement("h1");
        // h1.textContent = "Result";
        newdiv.classList.add('movie-container');
        newdiv.innerHTML = `
           
      <img src="${imgp}" alt="${ele.title}">`;
        // newdiv.innerHTML="hyy";
        // searchshowsdiv.parentNode.insertBefore(h1, searchshowsdiv);
        newdiv.addEventListener('click', function() {
            // Call a function and pass the movie ID
            handleShowsClick(ele.id);
        });
        searchshowsdiv.appendChild(newdiv);
    })
}

async function AiringToday(){
    const res=await fetch(todayAPI);
    const data=await res.json();
    console.log(data);
    showAiringtoday(data.results);
}
AiringToday();

function  showAiringtoday(showdata){
    // console.log(showdata);
    showdata.forEach(ele=>{
        // let imgp=IMGPATH+ele.poster_path;
        let imgp;
        // let imgp=IMGPATH+ele.poster_path;
        if(ele.poster_path===null){
            //   imgp='imge.png';
            imgp='https://cdn.pixabay.com/photo/2020/06/04/05/07/florida-5257191_640.png'
           }else{
            imgp = IMGPATH + ele.poster_path;
           }
        const newdiv = document.createElement('div');

        newdiv.classList.add('movie-container');
        newdiv.innerHTML = ` <img src="${imgp}" alt="${ele.name}"></img>`
        newdiv.addEventListener('click', function() {
            // Call a function and pass the movie ID
            handleShowsClick(ele.id);
        });
        todayDiv.appendChild(newdiv)
    })
}

async function popularAPIsearch(){
    const res=await fetch(popularAPI);
    const data=await res.json();
    // console.log(data.results);
    showpopularShows(data.results);
}
popularAPIsearch();

function showpopularShows(showdata){
    // console.log(showdata);
    showdata.forEach(ele=>{
        let imgp;
        // let imgp=IMGPATH+ele.poster_path;
        if(ele.poster_path===null){
            //   imgp='imge.png';
            imgp='https://cdn.pixabay.com/photo/2020/06/04/05/07/florida-5257191_640.png'
           }else{
            imgp = IMGPATH + ele.poster_path;
           }
        const newdiv = document.createElement('div');
        newdiv.classList.add('movie-container');
        newdiv.innerHTML = ` <img src="${imgp}" alt="${ele.name}"></img>`
        newdiv.addEventListener('click', function() {
            // Call a function and pass the movie ID
            handleShowsClick(ele.id);
        });
        popularshowdiv.appendChild(newdiv)
    })
    
}



async function topRated(){
    const res=await fetch(topratedAPI);
    const data=await res.json();
    // console.log(data.results);
    showToprated(data.results);
}

function showToprated(showdata){
    showdata.forEach(ele=>{
        let imgp=IMGPATH+ele.poster_path;
        const newdiv=document.createElement('div');
        newdiv.classList.add('movie-container');
        newdiv.innerHTML = ` <img src="${imgp}" alt="${ele.name}"></img>`
        newdiv.addEventListener('click', function() {
            // Call a function and pass the movie ID
            handleShowsClick(ele.id);
        });
        toprateddiv.appendChild(newdiv)
    })
}
topRated();

