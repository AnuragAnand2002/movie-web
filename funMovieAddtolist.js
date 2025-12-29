function  handleMovieAddtolist(eleid){
    // console.log(eleid);
    var xhr = new XMLHttpRequest();
            
            // Configure it: POST-request for the URL /store_eleid.php
            xhr.open('POST', 'movieidStore.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            // Send the request over the network
            xhr.send('eleid=' + encodeURIComponent(eleid));

            // This will be called after the response is received
            xhr.onload = function() {
                if (xhr.status != 200) {
                    // analyze HTTP response status
                    alert(`Error ${xhr.status}: ${xhr.statusText}`);
                } else {
                    // show the result `Success: ${xhr.responseText}`
                    alert( "movie added to watchlist");
                }
            };
 }