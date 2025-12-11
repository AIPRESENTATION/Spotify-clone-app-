
<html>
    <head>
        <title>
            Spotify Clone
        </title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
        <script type="module" src="https://pyscript.net/releases/2024.5.2/core.js"></script>
        <link rel="stylesheet" href="main.css">
           </head>
    <body>

        <i class="fa-solid fa-bars icon" onclick="toggleSidebar()"></i>
    <aside class="sidebar">
       
      <div class="logo">
        <svg viewBox="0 0 1134 340" class="spotify-logo">
          <title>Spotify</title>
          <path
            fill="currentColor"
            d="M8 171c0 92 76 168 168 168s168-76 168-168S268 4 176 4 8 79 8 171zm230 78c-39-24-89-30-147-17-14 2-16-18-4-20 64-15 118-8 162 19 11 7 0 24-11 18zm17-45c-45-28-114-36-167-20-17 5-23-21-7-25 61-18 136-9 188 23 14 9 0 31-14 22zM80 133c-17 6-28-23-9-30 59-18 159-15 221 22 17 9 1 37-17 27-54-32-144-35-195-19zm379 91c-17 0-33-6-47-20-1 0-1 1-1 1l-16 19c-1 1-1 2 0 3 18 16 40 24 64 24 34 0 55-19 55-47 0-24-15-37-50-46-29-7-34-12-34-22s10-16 23-16 25 5 39 15c0 0 1 1 2 1s1-1 1-1l14-20c1-1 1-1 0-2-16-13-35-20-56-20-31 0-53 19-53 46 0 29 20 38 52 46 28 6 32 12 32 22 0 11-10 17-25 17zm95-77v-13c0-1-1-2-2-2h-26c-1 0-2 1-2 2v147c0 1 1 2 2 2h26c1 0 2-1 2-2v-46c10 11 21 16 36 16 27 0 54-21 54-61s-27-60-54-60c-15 0-26 5-36 17zm30 78c-18 0-31-15-31-35s13-34 31-34 30 14 30 34-12 35-30 35zm68-34c0 34 27 60 62 60s62-27 62-61-26-60-61-60-63 27-63 61zm30-1c0-20 13-34 32-34s33 15 33 35-13 34-32 34-33-15-33-35zm140-58v-29c0-1 0-2-1-2h-26c-1 0-2 1-2 2v29h-13c-1 0-2 1-2 2v22c0 1 1 2 2 2h13v58c0 23 11 35 34 35 9 0 18-2 25-6 1 0 1-1 1-2v-21c0-1 0-2-1-2h-2c-5 3-11 4-16 4-8 0-12-4-12-12v-54h30c1 0 2-1 2-2v-22c0-1-1-2-2-2h-30zm129-3c0-11 4-15 13-15 5 0 10 0 15 2h1s1-1 1-2V93c0-1 0-2-1-2-5-2-12-3-22-3-24 0-36 14-36 39v5h-13c-1 0-2 1-2 2v22c0 1 1 2 2 2h13v89c0 1 1 2 2 2h26c1 0 1-1 1-2v-89h25l37 89c-4 9-8 11-14 11-5 0-10-1-15-4h-1l-1 1-9 19c0 1 0 3 1 3 9 5 17 7 27 7 19 0 30-9 39-33l45-116v-2c0-1-1-1-2-1h-27c-1 0-1 1-1 2l-28 78-30-78c0-1-1-2-2-2h-44v-3zm-83 3c-1 0-2 1-2 2v113c0 1 1 2 2 2h26c1 0 1-1 1-2V134c0-1 0-2-1-2h-26zm-6-33c0 10 9 19 19 19s18-9 18-19-8-18-18-18-19 8-19 18zm245 69c10 0 19-8 19-18s-9-18-19-18-18 8-18 18 8 18 18 18zm0-34c9 0 17 7 17 16s-8 16-17 16-16-7-16-16 7-16 16-16zm4 18c3-1 5-3 5-6 0-4-4-6-8-6h-8v19h4v-6h4l4 6h5zm-3-9c2 0 4 1 4 3s-2 3-4 3h-4v-6h4z"
          ></path>
        </svg>
      </div>
   
      <nav class="nav-menu">
        <a href="#" class="nav-item active">
          <i class="fa-solid fa-house"></i>
          <span>Home</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fa-solid fa-magnifying-glass"></i>
          <span>Search</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fa-solid fa-bookmark"></i>
          <span>Your Library</span>
        </a>
      </nav>

      <div class="playlist-section">
        <a href="#" class="nav-item">
          <div class="icon-container">
            <i class="fa-solid fa-plus"></i>
          </div>
          <span>Create Playlist</span>
        </a>
        <a href="#" class="nav-item">
          <div class="icon-container heart">
            <i class="fa-solid fa-heart"></i>
          </div>
          <span>Liked Songs</span>
        </a>
      </div>

      <div class="footer">
        <p>Cookies</p>
        <p>Privacy</p>
        <button class="language-btn">
          <i class="fa-solid fa-globe"></i>
          <span>English</span>
        </button>
      </div>
    </aside>
<!----main content-->

  <div class="main-content">
    <div class="main">
        <H1 class="change-1">ENJOY THE MUSIC  EVERY <SPAN ID="CHANGE"></SPAN></H1>
        </div>
  </div>
  <div class="nav_bar">
    <div class="navitems">
  <nav>
    
    <a href="signin.php"><button class="frame_nav">SignIn</button></a>
    <span class="line"></span>
    <a href="signup.php"><button class="frame_nav">SignUp</button></a>
     <a href="#"><i class="fa-solid fa-circle-user user_icon"></i></a>
  </nav>  
</div>
</div>
<!-----album-->
  <h4 CLASS="TAG">RECENTLY PLAYED</h4>
 
  <!----songs---->
  
   <div class="album-grid" id="albumGrid">
  <div class="album-card">
    <div class="album-image-container">
      <img src="animal.jpg" alt="Viva La Vida">
      <div class="playbtn">
      <button class="album-play-button" onclick="togglePlay('ani', this)">
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    </div>

    <h3 class="album-title">Ammayie Ammayie </h3>
    <p class="album-artist">Animal</p>
    <!-- Audio -->
    <audio id="ani" src="animal.mp3"></audio>
  </div>
  <!----->
  <div class="album-card">
    <div class="album-image-container">
      <img src="th (1).jpeg" alt="Viva La Vida">
      <div class="playbtn">
      <button class="album-play-button" onclick="togglePlay('tum', this)">
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    </div>

    <h3 class="album-title">TUM HI HO</h3>
    <p class="album-artist">Aashiki 2</p>
    <!-- Audio -->
    <audio id="tum" src="tum.mp3"></audio>
  </div>
  <!------>
  <div class="album-card">
    <div class="album-image-container">
      <img src="th (3).jpeg" alt="Viva La Vida">
      <div class="playbtn">
      <button class="album-play-button" onclick="togglePlay('die', this)">
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    </div>

    <h3 class="album-title">DIE WITH A SMILE</h3>
    <p class="album-artist">loda gaga and bruno mars</p>
    <!-- Audio -->
    <audio id="die" src="die.mp3"></audio>
  </div>
  <!------->
 
  <div class="album-card">
    <div class="album-image-container">
      <img src="th (2).jpeg" alt="COURT">
      <div class="playbtn">
      <button class="album-play-button" onclick="togglePlay('court', this)">
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    </div>

    <h3 class="album-title">PREMALO</h3>
    <p class="album-artist">Arijit Singh,Vijai Bulganini COURT</p>
    <!-- Audio -->
    <audio id="court" src="music.mp3"></audio>
  </div>
  <div class="album-card">
    <div class="album-image-container">
      <img src="th (4).jpeg" alt="Viva La Vida">
      <div class="playbtn">
      <button class="album-play-button" onclick="togglePlay('mat', this)">
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    </div>

    <h3 class="album-title">matushka </h3>
    <p class="album-artist">ULTRAFUNK</p>
    <!-- Audio -->
    <audio id="mat" src="matushuk.mp3"></audio>
  </div>
  <div class="album-card">
    <div class="album-image-container">
      <img src="th.jpeg" alt="Viva La Vida">
      <div class="playbtn">
      <button class="album-play-button" onclick="togglePlay('dand', this)">
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    </div>

    <h3 class="album-title">DANDELIONS</h3>
    <p class="album-artist">Ruth B</p>
    <!-- Audio -->
    <audio id="dand" src="dandelions.mp3"></audio>
  </div>
  <div class="album-card">
    <div class="album-image-container">
      <img src="https://i.scdn.co/image/ab67616d00001e02e21cc1db05580b6f2d2a3b6e" alt="Viva La Vida">
      <div class="playbtn">
      <button class="album-play-button" onclick="togglePlay('viva', this)">
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    </div>

    <h3 class="album-title">Viva La Vida</h3>
    <p class="album-artist">Coldplay</p>
    <!-- Audio -->
    <audio id="viva" src="vivia.mp3"></audio>
  </div>
</div>
<div class="footertag"><p>
  show all
</p></div>
<!------->
<h4 CLASS="LIST2">POPULAR HIT SONGS</h4>
<div class="song-container">
    
  <div class="song">
    <a href="https://www.thetimes.co.uk/article/best-songs-2025-gvkrc2msw" target="_blank">
      <img src="dc.jpeg" alt="Fontaines D.C.">
    </a>
    <div class="playbtn1">
      <button class="play-button" >
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    <h3>Before You I Just Forget</h3>
    <p>Fontaines D.C.</p>
  </div>

  <div class="song">
    <a href="https://www.thetimes.co.uk/article/best-songs-2025-gvkrc2msw" target="_blank">
      <img src="green.jpeg" alt="Green Day">
    </a>
    <div class="playbtn1">
      <button class="play-button" >
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    <h3>Smash It Like Belushi</h3>
    <p>Green Day</p>
  </div>

  <div class="song">
    <a href="https://www.thetimes.co.uk/article/best-songs-2025-gvkrc2msw" target="_blank">
      <img src="rema.jpeg" alt="Rema">
    </a>
    <div class="playbtn1">
      <button class="play-button" >
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    <h3>Bout U</h3>
    <p>Rema</p>
  </div>

  <div class="song">
    <a href="https://www.thetimes.co.uk/article/best-songs-2025-gvkrc2msw" target="_blank">
      <img src="df.jpeg" alt="Mariah Carey">
    </a>
    <div class="playbtn1">
      <button class="play-button" >
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    <h3>Don't Forget About Us (Remix)</h3>
    <p>Mariah Carey</p>
  </div>

  <div class="song">
    <a href="https://www.thetimes.co.uk/article/best-songs-2025-gvkrc2msw" target="_blank">
      <img src="shura.jpeg" alt="Shura">
    </a>
    <div class="playbtn1">
      <button class="play-button" >
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    <h3>World's Worst Girlfriend</h3>
    <p>Shura</p>
  </div>
  <div class="song">
    <a href="https://www.thetimes.co.uk/article/best-songs-2025-gvkrc2msw" target="_blank">
      <img src="pre.jpeg" alt="Prefect">
    </a>
    <div class="playbtn1">
      <button class="play-button" >
        <i class="fa-solid fa-play"></i>
      </button>
    </div>
    <h3>PREFECT</h3>
    <p>ed-shreen</p>
  </div>
</div>
<div class="footertag2"><p>
  show all
</p></div>

<!------>
<h4 class="list3">POPULAR ARTIST</h4>
<div class="artcontain">
  <div class="art">
    <div class="artimg">
      <img src="a1.jpg">

    </div>
    <h3>AIJTH SINGH</h3>
  </div>
  <div class="art">
    <div class="artimg">
      <img src="a2.jpg">

    </div>
    <h3>DHANUSH</h3>
  </div>
  <div class="art">
    <div class="artimg">
      <img src="a3.jpg">

    </div>
    <h3>ANIRUDH</h3>
  </div>
  <div class="art">
    <div class="artimg">
      <img src="a4.jpg">

    </div>
    <h3>DEVI SRI PRASAD</h3>
  </div>
  <div class="art">
    <div class="artimg">
      <img src="a5.jpg">

    </div>
    <h3>SID-SRIRAM</h3>
  </div>
  <div class="art">
    <div class="artimg">
      <img src="a6.jpg">

    </div>
    <h3>S.P BALASUBRAMANYAM</h3>
  </div>
</div>
<div class="footertag3"><p>
  show all
</p></div>
<div class="footer1">
  <div class="company">
    <ul>
      <li id="o">Company</li>
      <li class="cr">About</li>
      <li class="cr">Jobs</li>
      <li class="cr">For the Record</li>
    </ul>
  </div>
  <div class="comucates">
    <ul>
      <li id="o">Communities</li>
      <li class="cr">For Artists</li>
      <li class="cr">Developers</li>
      <li class="cr"> Advertising</li>
      <li class="cr">Investors</li>
      <li class="cr"> Vendors</li>
    </ul>
  </div>
  <div class="useful">
    <li id="o">Useful links</li>
    <li class="cr">Support</li>
    <li class="cr">Free Mobile</li>
    <li class="cr">App</li>
  </div>
  <div class="plans">
    <li id="o">Spotify Plans</li>
    <li class="cr">Premium Individual</li>
    <li class="cr">Premium Duo</li>
    <li class="cr">Premium Family</li>
    <li class="cr">Premium Student</li>
    <li class="cr">Spotify Free</li>
  </div>
  <div class="iconsf">
    <i class="fa-brands fa-instagram"></i>
    <i class="fa-brands fa-x-twitter"></i>
    <i class="fa-brands fa-facebook"></i>
  </div>
  <span class="l1"></span>
<div class="king">
<p>Legel</p>
<p>Safety & Privacy Center</p>
<p>Privacy Policy</p>
<p>Cookies</p>
<p>About Ads</p>
<p>Accessibility</p>
</div>
 <p id="foot">© 2025 Spotify AB</p>

  
</div>

</div>
  


  <script>
   
function toggleSidebar() {
    var sidebar = document.querySelector('.sidebar');
    var bar =document.querySelector('.icon');
   
               
        if (sidebar.style.display === 'none' || sidebar.style.display === '') {
                sidebar.style.display = 'flex';
                
            } else {
                    sidebar.style.display = 'none';                 
                }
            }
 </script>
   <script>
  function togglePlay(id, button) {
  const audio = document.getElementById(id);
  const icon = button.querySelector('i');

  // Pause all other audio elements
  const allAudios = document.querySelectorAll('audio');
  allAudios.forEach(a => {
    if (a.id !== id) {
      a.pause();
      // Reset any playing icons to play state
      const otherButton = document.querySelector(`button[data-audio="${a.id}"]`);
      if (otherButton) {
        const otherIcon = otherButton.querySelector('i');
        otherIcon.classList.remove('fa-pause');
        otherIcon.classList.add('fa-play');
      }
    }
  });

  // Toggle play/pause for selected audio
  if (audio.paused) {
    audio.play();
    icon.classList.remove('fa-play');
    icon.classList.add('fa-pause');
  } else {
    audio.pause();
    icon.classList.remove('fa-pause');
    icon.classList.add('fa-play');
  }

  // Reset icon when the song ends
  audio.onended = () => {
    icon.classList.remove('fa-pause');
    icon.classList.add('fa-play');
  };
}

 
  var FOOTER = document.querySelector(".footertag");
var body = document.body;

FOOTER.addEventListener("click", function() {
    // Toggle logic
    if (body.style.overflowX === "scroll") {
        body.style.overflowX = "hidden";
    } else {
        body.style.overflowX = "scroll";
  
    }
});

var FOOTER2 = document.querySelector(".footertag2");
var body = document.body;

FOOTER2.addEventListener("click", function() {
    // Toggle logic
    if (body.style.overflowX === "scroll") {
        body.style.overflowX = "hidden";
    } else {
        body.style.overflowX = "scroll";
  
    }
});


var FOOTER3 = document.querySelector(".footertag3");
var body = document.body;

FOOTER2.addEventListener("click", function() {
    // Toggle logic
    if (body.style.overflowX === "scroll") {
        body.style.overflowX = "hidden";
    } else {
        body.style.overflowX = "scroll";
  
    }
});

  


</script>

        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
        <script>
           
            let type = new Typed("#CHANGE", {
                strings: ["TIME...!", "WHERE...!", "MINUTE..!", "SECONDS...!"],
                typeSpeed: 70,     
                backSpeed: 70,      
                loop: true           
            });
    
            AOS.init();
        </script>

    </body>
</html>
