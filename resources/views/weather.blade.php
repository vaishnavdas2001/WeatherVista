<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=K2D:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&family=Kaushan+Script&family=Kavoon&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Poetsen+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Rubik+Glitch&display=swap" rel="stylesheet">
    <title>Weather Forecast</title>
    <link rel="stylesheet" href="styles.css"> <!-- External CSS file -->
    <link href="/css/weather.css" rel="stylesheet" />
    <!-- <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            color: #fff;
            min-height: 100vh;
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        main {
            width: 90%;
            max-width: 1200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        /* Weather Container */
        .weather-container3 {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px;
            background: rgba(0, 0, 0, 0.3);
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .weather-main3 h3 {
            font-size: 22px;
            color: #F3F4F6;
            margin: 5px 0;
        }

        .weather-main3 h1 {
            font-size: 60px;
            font-weight: bold;
            color: #FFD700; /* Gold color for temperature */
            margin: 10px 0;
        }

        .weather-main3 p {
            font-size: 18px;
            color: #E0E0E0;
        }

        .weather-main3 img {
            width: 120px;
            margin: 20px 0;
            transition: transform 0.5s;
        }

        .weather-main3 img:hover {
            transform: scale(1.1);
        }

        /* Highlights Section */
        .highlights3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 40px;
            background: rgba(0, 0, 0, 0.2);
        }

        .highlight-box3, .highlight-box2 {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .highlight-box3:hover, .highlight-box2:hover {
            transform: translateY(-10px);
        }

        .highlight-box3 h3, .highlight-box2 h3 {
            font-size: 20px;
            color: #FFD700;
            margin-bottom: 10px;
        }

        .highlight-box3 img {
            width: 60px;
            margin: 15px 0;
        }

        .highlight-box3 h1, .highlight-box2 h1 {
            font-size: 35px;
            color: #fff;
        }

        .highlight-box2 {
            font-size: 18px;
            color: #fff;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .weather-container3 {
                flex-direction: column;
                padding: 30px;
            }

            .weather-main3 h1 {
                font-size: 50px;
            }

            .highlights3 {
                grid-template-columns: 1fr;
                padding: 20px;
            }
        }
    </style> -->
<!-- </head>
<body>

<main>
    <section class="weather-container3">
        <div class="weather-main3">
            <h3>{{ $weatherData['city'] }}</h3>
            <h3>{{ $weatherData['time'] }}</h3>
            <h1>{{ $weatherData['temperature'] }}</h1>
            <h3>{{ ucfirst($weatherData['condition']) }}</h3>
            <p>Feels like {{ $weatherData['feels_like'] }}</p>
            <img src="{{ $weatherData['icon'] }}" alt="Weather Icon">
        </div>
    </section>

    <section class="highlights3">
        <div class="highlight-box3">
            <h3>Humidity</h3>
            <img src="../images/humidity.png" class="himage" alt="humidity">
            <h1>{{ $weatherData['humidity'] }}</h1>
        </div>
        <div class="highlight-box3">
            <h3>Precipitation</h3>
            <img src="../images/precipitation.png" class="himage" alt="precipitation"> 
            <h1>{{ $weatherData['precipitation'] }}</h1>
        </div>
        <div class="highlight-box3">
            <h3>Wind</h3>
            <img src="../images/wind.png" class="himage" alt="wind"> 
            <h1>{{ $weatherData['wind'] }}</h1>
        </div>
        <div class="highlight-box2">
            <h3>Sunrise & Sunset</h3> 
            {{ $weatherData['sunrise'] }} - {{ $weatherData['sunset'] }}
        </div>
    </section>
</main>

</body> -->

<body>
    <main>
    <section class="weather-container3">
        <div class="weather-main3">
            <h4>{{ $weatherData['city'] }}</h4>
            <h4>{{ $weatherData['time'] }}</h4>
            <h1>{{ $weatherData['temperature'] }}</h1>
            <h6>{{ ucfirst($weatherData['condition']) }}</h6>
            <p>Feels like {{ $weatherData['feels_like'] }}</p>
            <!-- <img src="{{ $weatherData['icon'] }}" alt="Weather Icon"> -->
        </div>
    </section>
        <section class="highlights3">
            <div class="highlight-box3">
                <h3>Humidity</h3>
                <img src="../images/humidity.png" class="himage" alt="humdity">
                <h1>{{ $weatherData['humidity'] }}</h1>
            </div>
            <div class="highlight-box3">
                <h3 class="pheading">Precipitation</h3>
                <img src="../images/precipitation.png" class="himage" alt="precipitation"> 
                <h1>{{ $weatherData['precipitation'] }}</h1>
            </div>
            <div class="highlight-box3">
                <h3 class="wheading">Wind</h3>
                <img src="../images/wind.png" class="himage" alt="wind"> 
                <h1>{{ $weatherData['wind'] }}</h1>
            </div>
            <div class="highlight-box2">
                <h3 class="wheading">Sunrise&Sunset</h3>
                <h1>{{ $weatherData['wind'] }}</h1>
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
    </main>
</body>
</html>
