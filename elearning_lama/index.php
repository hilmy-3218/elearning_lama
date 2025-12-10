<?php
session_start();
$site_name = 'HilLearn'; 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Elearning SMK</title>
    <link rel="stylesheet" href="assets/css/styles.css"/>
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <script src="../custom-scripts.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  </head>
  <body>
    <main>
      <!-- Header Start -->
      <header>
        <nav class="nav container">
          <h2 class="nav_logo"><a href="#"><i class="fa-solid fa-graduation-cap"></i> Elearning</a></h2>
          <ul class="menu_items">
            <img src="images/times.svg" alt="timesicon" id="menu_toggle" />
            <li><a href="auth/login.php" class="nav_link">Login</a></li>
            <li><a href="auth/register.php" class="nav_link">Register</a></li>
          </ul>
          <img src="images/bars.svg" alt="timesicon" id="menu_toggle" />
        </nav>
      </header>
      <!-- Header End -->
      <!-- Hero Start -->
      <section class="hero">
        <div class="icons">
            <i class="fa-solid fa-computer"></i>
            <i class="fa-solid fa-graduation-cap"></i>
            <i class="fa-solid fa-book"></i>
            <i class="fa-solid fa-pencil"></i>
            <i class="fa-solid fa-headphones"></i>
        </div>
        
        <div class="row container">
          <div class="column fade-slide">
            <img src="images/depan.png" alt="Gambar Lingkaran" class="circle-img" />
            <h2><span class="biru">Selamat</span> Datang Di<br/>Web <span class="biru">Elearning</span> SMK</h2>
            <p>Platform E-Learning SMK ini dirancang sebagai media pembelajaran digital bagi siswa dan guru untuk mendukung kegiatan belajar mengajar secara lebih interaktif dan fleksibel.</p>
            <div class="buttons">
              <button class="btn" onclick="window.location.href='auth/login.php'"><i class="fa-solid fa-user"></i> Login</button>
              <button class="btn" onclick="window.location.href='auth/register.php'">Register</button>
            </div>
          </div>
        <div class="scene robot-container">
            <div class="robot fade-out">
                <div class="greeting" id="greeting">Selamat Datang!</div>
                <div class="cube" id="head">
                    <div class="face front">
                        <div class="eyes">
                            <div class="eye-container">
                                <div>
                                    <div class="eye-line"></div>
                                </div>
                                <div>
                                    <div class="eye-line"></div>
                                </div>
                            </div>
                            <div class="smile">
                                <div class="smile-line"></div>
                            </div>
                        </div>
                    </div>
                    <div class="face back"></div>
                    <div class="face right"></div>
                    <div class="face left"></div>
                    <div class="face top"></div>
                    <div class="face bottom"></div>
                </div>

                <div class="body" id="body">
                    <div class="arm left" id="left-arm">
                        <div class="hand"><span></span></div>
                    </div>
                    <div class="arm right" id="right-arm">
                        <div class="hand"><span></span></div>
                    </div>
                </div>
            </div>
            <div class="stage"></div>
            <div class="particles">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        </div>
        <!-- chat bot -->
         <!-- Chatbot Popup -->
        <div class="chatbot-popup" id="chatbot">
          <div class="chat-header">
            <i class="fa-solid fa-robot"></i>
            <span>Bot Elearning</span>
            <i class="fa-solid fa-xmark close-btn" id="closeChat"></i>
          </div>
          <div class="chat-body" id="chatBody">
            <div class="bot-msg">Halo! 👋 Saya bot Elearning. Ada yang bisa saya bantu?</div>
          </div>
          <div class="quick-replies" id="quickReplies">
            <button>web 📘</button>
            <button>Login 🔐</button>
            <button>Login Guru</button>
            <button>Ujian</button>
            <button>Kelas</button>
            <button>Waktu 🕒</button>
          </div>
          <div class="chat-footer">
            <input type="text" id="userInput" placeholder="Ketik pesan..." />
            <button id="sendBtn"><i class="fa-solid fa-paper-plane"></i></button>
          </div>
        </div>
        <footer>
          <p>Creator: Hilmiy | <i class="fa-solid fa-school"></i> SMKN 2 Kediri</p>
        </footer>
      </section>
      <!-- Hero End-->
    </main>
    <script src="assets/js/main.js"></script>
  </body>
</html>