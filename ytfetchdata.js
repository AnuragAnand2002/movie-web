
const API_KEY = 'AIzaSyBmFwLwRyoAhQB_Yzx43H2pNgt8knRpdDM';
async function fetchTrailerVideoIds(movieName) {
        const searchUrl = `https://www.googleapis.com/youtube/v3/search?key=${API_KEY}&part=snippet&q=${movieName}+trailer&type=video`;
        const response = await fetch(searchUrl);
        const data = await response.json();
        // console.log(data);
        return data.items.slice(0,1).map(item => item.id.videoId);
    }

    function loadYouTubeAPI(movieTitle) {
        var script = document.createElement('script');
        script.src = 'https://www.youtube.com/iframe_api';
        document.head.appendChild(script);

        script.onload = function() {
            onYouTubeIframeAPIReady(movieTitle);
        };
    }
   

    function onYouTubeIframeAPIReady(movieTitle) {
        // console.log(movieTitle);
        if(movieTitle){
        fetchTrailerVideoIds(movieTitle).then(videoIds => {
            const trailer=document.getElementById('trailer');
            trailer.innerHTML='';
            videoIds.forEach(videoId => {
                const playerDiv = document.createElement('div');
                playerDiv.classList.add('movie-trailer');
                playerDiv.id = `player-${videoId}`;
                trailer.appendChild(playerDiv);
                
                // Initialize YouTube player
                new YT.Player(playerDiv.id, {
                    height: '250',
                    width: '350',
                    videoId: videoId,
                    playerVars: {
                        'autoplay': 0,
                        'controls': 1,
                        'fs': 1,
                        'rel': 0,
                        'modestbranding': 1
                    }
                });
            });
        }).catch(error => console.error('Error fetching trailers:', error));
    }
}