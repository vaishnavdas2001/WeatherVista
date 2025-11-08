<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=K2D:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&family=Kaushan+Script&family=Kavoon&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Poetsen+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Rubik+Glitch&display=swap" rel="stylesheet">
    <link href="/css/welcome.css" rel="stylesheet" />
<body>
<head>
    <title>WeatherVista</title>
</head>
<header>
    <div class="logo">Weather<span>Vista</span></div>
    
    <!-- Laravel Form with Search Input -->
    <form action="{{ route('search') }}" method="GET" id="searchForm">
        <input type="text" placeholder="Search a city" name="city" class="search-bar1" id="searchInput">
    </form>

    <nav>
        <a href="#newsSection">News</a>
        <a href="#contactSection">Contact us</a>
    </nav>
</header>
    <main>
        <section class="weather-container">
            <div class="weather-box">
                <p>Sunday 10:22AM</p>
                <p>32&deg;c</p>
                <p>Sunny ☀️</p>
                <p>28&deg;~34&deg; Feels like 36&deg;c</p>
            </div>
            <div class="weather-main">
                <h3>Kerala</h3>
                <h3>10:22AM</h3>
                <h1>32&deg;c ☀️</h1>
                <h3>Sunny</h3>
                <p>28&deg;~34&deg; Feels like 36&deg;c</p>
            </div>
            <div class="add-city"><h3>Add your city +</h3></div>
        </section>
        <section class="highlights">
            <h2>Today's Highlights</h2>
            <div class="highlight-box">
                <h3>Humidity</h3>
                <img src="../images/humidity.png" class="himage" alt="humdity">
                 <h1>60%</h1>
            </div>
            <div class="highlight-box">
                <h3 class="pheading">Precipitation</h3>
                <img src="../images/precipitation.png" class="himage" alt="precipitation"> 
                <h1>9%</h1>
            </div>
            <div class="highlight-box">
                <h3 class="wheading">Wind</h3>
                <img src="../images/wind.png" class="himage" alt="wind"> 
               <h1>10%</h1>
            </div>
            <div class="highlight-box2">
                <h3>Sunrise & Sunset</h3>
                  <p>06.22AM & 06.33PM</p>
            </div>
        </section>
    </main>
</body>
</html>

<!-- NEWS PAGE START -->
<div class="container" id="newsSection">
    <h1>Latest News</h1>

    <div class="news-card">
      <img src="../images/flood.jpg" alt="Flood Image">
      <div class="news-content">
        <h3>Kerala IMD weather update:Heavy rains prompt orange alert in 4 regions</h3>
        <p>Kerala braces for heavy downpours on Thursday. The India Meteorological Department (IMD) has issued an orange alert for Kollam, Ernakulam, Idukki, and Thrissur, predicting very heavy rainfall (6-20 cm). Eight other districts are under a yellow alert, anticipating heavy rainfall (6-11 cm). Light to moderate rainfall.</p>
      </div>
    </div>

    <div class="news-card">
      <img src="../images/cyclone.jpg" alt="Cyclone Image">
      <div class="news-content">
        <h3>Cyclone Fengal: IMD issues heavy rain alert for tomorrow, schools closed in several districts</h3>
        <p>The India Meteorological Department has issued a warning of significant rainfall in Kerala due to cyclone Fengal. Heavy rain is expected in northern and central parts of the state on Tuesday. Red alerts are issued for five northern districts. Educational institutions in several districts are declared closed. Residents are advised to stay safe.</p>
      </div>
    </div>

    <div class="news-card">
      <img src="../images/rain.jpg" alt="Rain Image">
      <div class="news-content">
        <h3>Kerala, Tamil Nadu on high rainfall alert; North India to see chilly November; Full IMD report inside</h3>
        <p>The IMD has issued heavy rainfall warnings for Kerala, Tamil Nadu, and Puducherry due to deep atmospheric circulation over the Gulf of Mannar. Rainfall recorded reached up to 11 cm in Tamil Nadu, and heavy rain between 12-20 cm is expected in parts of southern India. Precautions are advised.</p>
      </div>
    </div>

  </div> 

<!-- NEWS PAGE END -->

<!-- FOOTER STARTS -->
<footer>
  <div class="footer-container">
    <div class="footer-left">
      <h2 class="logo">Weather<span>Vista</span></h2>
    </div>

    <div class="footer-center">
      <nav class="footer-nav">
        <a href="#">Home</a>
        <a href="#">Contact us</a>
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
      </nav>
    </div>

    <div class="footer-right">
    <a href="#"><img src="../images/youtube.png" alt="YouTube"></a>
    <a href="#"><img src="../images/twitter.png"></a>
    <a href="#"><img src="../images/facebook.png" alt="Facebook"></a>
    <a href="#"><img src="../images/instagram.png" alt="Instagram"></a>
    </div>
  </div>

  <div class="footer-bottom">
    <p>Weather data provided by [OpenWeatherMap, MeteoGroup, Weatherstack]</p>
    <p>© 2025 WeatherVista. All rights reserved.</p>
  </div>
</footer>

<!-- FOOTER ENDS -->







    <!-- <main>
        <section class="weather-container3">
            <div class="weather-main3">
                <h3>Mumbai</h3>
                <h3>11:48AM</h3>
                <h1>34&deg;c ☀️</h1>
                <h3>Sunny</h3>
                <p>28&deg;~34&deg; Feels like 36&deg;c</p>
            </div>
        </section>
        <section class="highlights3">
            <div class="highlight-box3">
                <h3>Humidity</h3>
                <img src="../images/humidity.png" class="himage" alt="humdity">
                 <h1>60%</h1>
            </div>
            <div class="highlight-box3">
                <h3 class="pheading">Precipitation</h3>
                <img src="../images/precipitation.png" class="himage" alt="precipitation"> 
                <h1>9%</h1>
            </div>
            <div class="highlight-box3">
                <h3 class="wheading">Wind</h3>
                <img src="../images/wind.png" class="himage" alt="wind"> 
               <h1>10%</h1>
            </div>
            <div class="highlight-box2">
                <h3>Sunrise & Sunset</h3> 
                    06.22AM 06.33PM
            </div>
        </section>

        <div class="forecast">
            <h3>10-DAY FORECAST</h3>
            <div class="forecast-list">
                <div class="forecast-item">
                    <p>Today</p>
                    <p>21/02/2025</p>
                    <h4>28°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
                <div class="forecast-item">
                    <p>Monday</p>
                    <p>22/02/2025</p>
                    <h4>27°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
                <div class="forecast-item">
                    <p>Tuesday</p>
                    <p>23/02/2025</p>
                    <h4>26°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
                <div class="forecast-item">
                    <p>Wednesday</p>
                    <p>24/02/2025</p>
                    <h4>30°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
                <div class="forecast-item">
                    <p>Thursday</p>
                    <p>25/02/2025</p>
                    <h4>24°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
                <div class="forecast-item">
                    <p>Friday</p>
                    <p>26/02/2025</p>
                    <h4>27°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
                <div class="forecast-item">
                    <p>Saturday</p>
                    <p>27/02/2025</p>
                    <h4>26°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
                <div class="forecast-item">
                    <p>Sunday</p>
                    <p>28/02/2025</p>
                    <h4>26°</h4>
                    <img src="../images/sunrain.png" class="sunrain" alt="sun and rain"> 
                </div>
            </div>
        </div>
    </main> -->

    <script>
        
    searchInput.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        document.getElementById('searchForm').submit();
    }
});

</script>


</body>

</html>