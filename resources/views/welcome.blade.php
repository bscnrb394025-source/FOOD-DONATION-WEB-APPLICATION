<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodShare | Share Food. Reduce Waste.</title>

    <style>
        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #14251b;
            background: #fff;
        }

        a { text-decoration: none; }

        /* NAVIGATION */
        .navbar {
            min-height: 90px;
            padding: 15px 4.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #16834d;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo-leaf {
            width: 43px;
            height: 43px;
            background: #16834d;
            border-radius: 5px 28px 5px 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 25px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #202b24;
            font-weight: 600;
            font-size: 16px;
        }

        .nav-links a:hover { color: #16834d; }

        .nav-links .nav-register {
            background: #16834d;
            color: white;
            padding: 14px 25px;
            border-radius: 9px;
        }

        .nav-links .nav-register:hover {
            background: #116b3e;
            color: white;
        }

        /* HERO */
        .hero {
            min-height: 680px;
            position: relative;
            display: flex;
            align-items: center;
            padding: 65px 6.7%;
            background:
                linear-gradient(
                    90deg,
                    rgba(239,249,239,.97) 0%,
                    rgba(239,249,239,.88) 34%,
                    rgba(239,249,239,.40) 66%,
                    rgba(20,40,25,.12) 100%
                ),
                url("{{ asset('images/food-donation.jpg') }}") center/cover no-repeat;
        }

        .hero-container {
            width: 100%;
            max-width: 1420px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            align-items: center;
            gap: 55px;
        }

        .hero-content { max-width: 700px; }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,.88);
            color: #17683e;
            padding: 10px 18px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .hero h1 {
            font-size: clamp(43px, 5vw, 72px);
            line-height: 1.06;
            letter-spacing: -2.5px;
            margin: 0 0 27px;
            font-weight: 800;
            color: #10231a;
        }

        .hero h1 span { color: #16834d; }

        .hero-text {
            font-size: 20px;
            line-height: 1.7;
            color: #25352c;
            max-width: 690px;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn-green, .btn-outline {
            display: inline-block;
            padding: 17px 30px;
            border-radius: 11px;
            font-size: 17px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-green {
            background: #16834d;
            color: white;
            border: 2px solid #16834d;
        }

        .btn-green:hover {
            background: #116b3e;
            border-color: #116b3e;
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: white;
            color: #17683e;
            border: 2px solid #17683e;
        }

        .btn-outline:hover {
            background: #eaf6ee;
            color: #17683e;
            transform: translateY(-2px);
        }

        /* HERO CARD */
        .hero-card {
            background: white;
            border-radius: 22px;
            padding: 20px;
            max-width: 510px;
            width: 100%;
            margin-left: auto;
            box-shadow: 0 18px 55px rgba(0,0,0,.16);
        }

        .hero-card img {
            display: block;
            width: 100%;
            height: 270px;
            object-fit: cover;
            border-radius: 14px;
            margin-bottom: 22px;
        }

        .hero-card h2 {
            font-size: 27px;
            margin: 0 0 12px;
            line-height: 1.2;
            color: #14251b;
        }

        .hero-card p {
            color: #66716a;
            font-size: 17px;
            line-height: 1.55;
            margin: 0;
        }

        /* IMPACT */
        .impact {
            padding: 55px 7%;
            background: white;
            border-bottom: 1px solid #edf1ed;
        }

        .impact-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3,1fr);
            text-align: center;
        }

        .impact-item {
            padding: 15px;
            border-right: 1px solid #e4eae5;
        }

        .impact-item:last-child { border: none; }

        .impact-item h3 {
            color: #16834d;
            font-size: 30px;
            margin: 0 0 8px;
        }

        .impact-item p {
            color: #68736c;
            margin: 0;
        }

        /* GENERAL SECTIONS */
        .section { padding: 85px 7%; }

        .section-light { background: #f7faf8; }

        .section-heading {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 48px;
        }

        .section-heading h2 {
            font-size: 37px;
            margin: 0 0 14px;
            color: #14251b;
        }

        .section-heading p {
            color: #68736c;
            line-height: 1.7;
            font-size: 17px;
        }

        /* FEATURES */
        .features {
            max-width: 1150px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 25px;
        }

        .feature-card {
            padding: 30px;
            background: white;
            border: 1px solid #e5ebe6;
            border-radius: 16px;
            transition: .2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,.07);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: #e8f6ed;
            color: #16834d;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            margin: 0 0 12px;
            font-size: 21px;
        }

        .feature-card p {
            margin: 0;
            color: #68736c;
            line-height: 1.7;
        }

        /* HOW IT WORKS */
        .steps {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 25px;
        }

        .step {
            text-align: center;
            padding: 15px;
        }

        .step-number {
            width: 55px;
            height: 55px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #16834d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
        }

        .step h3 { font-size: 19px; }

        .step p {
            color: #68736c;
            line-height: 1.6;
        }

        /* CALL TO ACTION */
        .cta {
            background: linear-gradient(120deg,#176b43,#23945d);
            color: white;
            text-align: center;
            padding: 80px 20px;
        }

        .cta h2 {
            font-size: 38px;
            margin: 0 0 15px;
        }

        .cta p {
            font-size: 17px;
            max-width: 650px;
            margin: 0 auto 28px;
            line-height: 1.7;
            color: rgba(255,255,255,.9);
        }

        .cta-button {
            display: inline-block;
            background: white;
            color: #16834d;
            padding: 15px 28px;
            border-radius: 9px;
            font-weight: 800;
        }

        .cta-button:hover {
            background: #eaf6ee;
            color: #16834d;
        }

        /* FOOTER */
        footer {
            background: #142019;
            color: #cbd5ce;
            padding: 50px 7% 25px;
        }

        .footer-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 45px;
            padding-bottom: 35px;
        }

        .footer-brand h3 {
            color: white;
            font-size: 26px;
        }

        .footer-brand p {
            color: #aebbb2;
            line-height: 1.7;
            max-width: 420px;
        }

        .footer-column h4 {
            color: white;
            margin-top: 0;
        }

        .footer-column a {
            display: block;
            color: #aebbb2;
            margin-bottom: 13px;
        }

        .footer-column a:hover { color: white; }

        .footer-bottom {
            border-top: 1px solid #304038;
            padding-top: 22px;
            text-align: center;
            font-size: 13px;
            color: #94a29a;
        }

        /* RESPONSIVE */
        @media(max-width: 950px) {
            .hero-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-card {
                margin: 0;
                max-width: 550px;
            }

            .hero { background-position: center; }

            .features { grid-template-columns: repeat(2,1fr); }

            .steps { grid-template-columns: repeat(2,1fr); }
        }

        @media(max-width: 600px) {
            .navbar { padding: 15px 5%; }

            .logo { font-size: 23px; }

            .logo-leaf {
                width: 35px;
                height: 35px;
            }

            .nav-links { gap: 12px; }

            .nav-links a:not(.nav-register) { display: none; }

            .nav-links .nav-register {
                padding: 10px 14px;
                font-size: 14px;
            }

            .hero {
                padding: 55px 5%;
                background-position: center;
            }

            .hero h1 {
                font-size: 43px;
                letter-spacing: -1.5px;
            }

            .hero-text { font-size: 17px; }

            .hero-card { padding: 15px; }

            .hero-card img { height: 200px; }

            .hero-card h2 { font-size: 23px; }

            .impact-container { grid-template-columns: 1fr; }

            .impact-item {
                border-right: none;
                border-bottom: 1px solid #e4eae5;
                padding: 20px;
            }

            .impact-item:last-child { border-bottom: none; }

            .features, .steps, .footer-container {
                grid-template-columns: 1fr;
            }

            .section { padding: 60px 5%; }

            .section-heading h2, .cta h2 { font-size: 30px; }
        }

        /* FOODSHARE AI CHATBOT */
        #foodshare-chat-button {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 9999;
            border: none;
            border-radius: 50px;
            padding: 17px 23px;
            background: #16834d;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0,0,0,.2);
        }

        #foodshare-chat-button:hover { background: #116b3e; }

        #foodshare-chat-window {
            display: none;
            position: fixed;
            right: 25px;
            bottom: 95px;
            width: 360px;
            max-width: calc(100vw - 30px);
            height: 480px;
            max-height: calc(100vh - 125px);
            background: white;
            border-radius: 18px;
            overflow: hidden;
            z-index: 9999;
            box-shadow: 0 10px 40px rgba(0,0,0,.2);
            flex-direction: column;
            border: 1px solid #e5ebe6;
        }

        .foodshare-chat-header {
            background: #16834d;
            color: white;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .foodshare-chat-header h3 {
            margin: 0;
            font-size: 17px;
        }

        .foodshare-chat-header p {
            margin: 5px 0 0;
            font-size: 12px;
        }

        #foodshare-chat-close {
            border: none;
            background: transparent;
            color: white;
            font-size: 25px;
            cursor: pointer;
        }

        #foodshare-chat-messages {
            flex: 1;
            padding: 17px;
            overflow-y: auto;
            background: #f7faf8;
        }

        .foodshare-message {
            padding: 11px 14px;
            border-radius: 13px;
            margin-bottom: 12px;
            max-width: 85%;
            font-size: 14px;
            line-height: 1.5;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .foodshare-bot {
            background: white;
            color: #26352c;
            border: 1px solid #e5ebe6;
            margin-right: auto;
        }

        .foodshare-user {
            background: #16834d;
            color: white;
            margin-left: auto;
        }

        .foodshare-chat-input {
            display: flex;
            gap: 8px;
            padding: 12px;
            border-top: 1px solid #e5ebe6;
            background: white;
        }

        #foodshare-chat-text {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #dce5de;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        #foodshare-chat-send {
            border: none;
            background: #16834d;
            color: white;
            padding: 0 16px;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
        }

        #foodshare-chat-send:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        @media(max-width: 480px) {
            #foodshare-chat-window {
                right: 15px;
                bottom: 85px;
            }

            #foodshare-chat-button {
                right: 15px;
                bottom: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar">

        <a href="{{ route('home') }}" class="logo">
            <span class="logo-leaf">✦</span>
            FoodShare
        </a>

        <div class="nav-links">

            <a href="#about">About</a>
            <a href="#how-it-works">How It Works</a>

            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('dashboard') }}" class="nav-register">
                    My Dashboard
                </a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="nav-register">
                    Register
                </a>
            @endauth

        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-container">

            <div class="hero-content">

                <div class="hero-label">
                    🌱 Fighting Food Waste Together
                </div>

                <h1>
                    Share Food.
                    <br>
                    <span>Reduce Waste.</span>
                    <br>
                    Feed Communities.
                </h1>

                <p class="hero-text">
                    FoodShare connects people and organizations with
                    surplus food to communities and recipients who
                    need it. Together, we can reduce food waste and
                    make every donation count.
                </p>

                <div class="hero-buttons">
                    @guest
                        <a href="{{ route('register') }}" class="btn-green">
                            Donate Food
                        </a>

                        <a href="{{ route('register') }}" class="btn-outline">
                            Find Food
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn-green">
                            Go to Dashboard
                        </a>
                    @endguest
                </div>

            </div>

            <div class="hero-card">

                <img
                    src="{{ asset('images/food-donation.jpg') }}"
                    alt="Food donations prepared for the community"
                >

                <h2>Good Food Should Never Go to Waste</h2>

                <p>
                    Help redirect safe surplus food from donors
                    to people and organizations that need it.
                </p>

            </div>

        </div>
    </section>

    <!-- IMPACT -->
    <section class="impact">

        <div class="impact-container">

            <div class="impact-item">
                <h3>Donate</h3>
                <p>Share surplus food</p>
            </div>

            <div class="impact-item">
                <h3>Connect</h3>
                <p>Reach people in need</p>
            </div>

            <div class="impact-item">
                <h3>Reduce</h3>
                <p>Prevent food waste</p>
            </div>

        </div>
    </section>

    <!-- ABOUT -->
    <section class="section" id="about">

        <div class="section-heading">

            <h2>What FoodShare Does</h2>

            <p>
                FoodShare makes it easier to donate, request,
                match and track surplus food through one platform.
            </p>

        </div>

        <div class="features">

            <div class="feature-card">
                <div class="feature-icon">🌱</div>
                <h3>Donate Food</h3>
                <p>
                    Donors can post surplus food with its quantity,
                    expiry date and location so it can reach people
                    who need it.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🤝</div>
                <h3>Request Food</h3>
                <p>
                    Recipients and organizations can browse available
                    donations and request food for their communities.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🚚</div>
                <h3>Track Donations</h3>
                <p>
                    Follow donation requests, matching and delivery
                    progress through the FoodShare platform.
                </p>
            </div>

        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="section section-light" id="how-it-works">

        <div class="section-heading">

            <h2>How FoodShare Works</h2>

            <p>
                A simple process that brings surplus food
                closer to the people who need it.
            </p>

        </div>

        <div class="steps">

            <div class="step">
                <div class="step-number">1</div>
                <h3>Register</h3>
                <p>Create an account as a donor or recipient.</p>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <h3>Share or Browse</h3>
                <p>Post available food or browse existing donations.</p>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <h3>Request and Match</h3>
                <p>Recipients request food and donations are matched.</p>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <h3>Track Delivery</h3>
                <p>Follow the progress of food donations and deliveries.</p>
            </div>

        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="cta">

        <h2>Be Part of the Change</h2>

        <p>
            Every donation matters. Join FoodShare and help create
            a community where good food reaches people instead of
            going to waste.
        </p>

        @guest
            <a href="{{ route('register') }}" class="cta-button">
                Get Started Today
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="cta-button">
                Visit Your Dashboard
            </a>
        @endguest

    </section>

    <!-- FOOTER -->
    <footer>

        <div class="footer-container">

            <div class="footer-brand">
                <h3>🌱 FoodShare</h3>

                <p>
                    Connecting surplus food with communities in need.
                    Together, we can reduce food waste and make every
                    donation count.
                </p>
            </div>

            <div class="footer-column">
                <h4>Explore</h4>
                <a href="#about">About Us</a>
                <a href="#how-it-works">How It Works</a>
            </div>

            <div class="footer-column">
                <h4>Account</h4>

                @guest
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @else
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @endguest
            </div>

        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} FoodShare. All rights reserved.
        </div>

    </footer>

    <!-- FOODSHARE AI CHATBOT BUTTON -->
    <button id="foodshare-chat-button" type="button">
        💬 Chat with FoodShare AI
    </button>

    <!-- FOODSHARE AI CHATBOT WINDOW -->
    <div id="foodshare-chat-window">

        <div class="foodshare-chat-header">
            <div>
                <h3>🌱 FoodShare Assistant</h3>
                <p>Here to help you!</p>
            </div>

            <button id="foodshare-chat-close" type="button">
                &times;
            </button>
        </div>

        <div id="foodshare-chat-messages">
            <div class="foodshare-message foodshare-bot">
                Hello! 👋 Welcome to FoodShare.

                I can help you learn how to donate food, request food, register and use our platform.

                How can I help you today?
            </div>
        </div>

        <form class="foodshare-chat-input" id="foodshare-chat-form">

            <input
                type="text"
                id="foodshare-chat-text"
                placeholder="Type your message..."
                maxlength="2000"
                autocomplete="off"
                required
            >

            <button id="foodshare-chat-send" type="submit">
                Send
            </button>

        </form>
    </div>

    <!-- CHATBOT JAVASCRIPT -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const chatButton = document.getElementById('foodshare-chat-button');
        const chatWindow = document.getElementById('foodshare-chat-window');
        const closeButton = document.getElementById('foodshare-chat-close');
        const chatForm = document.getElementById('foodshare-chat-form');
        const chatInput = document.getElementById('foodshare-chat-text');
        const messages = document.getElementById('foodshare-chat-messages');
        const sendButton = document.getElementById('foodshare-chat-send');

        const chatbotUrl = "{{ route('chatbot.message') }}";
        const csrfToken = "{{ csrf_token() }}";

        // Open chatbot
        chatButton.addEventListener('click', function () {
            chatWindow.style.display = 'flex';
            chatButton.style.display = 'none';
            chatInput.focus();
        });

        // Close chatbot
        closeButton.addEventListener('click', function () {
            chatWindow.style.display = 'none';
            chatButton.style.display = 'block';
        });

        // Display messages
        function addMessage(message, sender) {

            const messageDiv = document.createElement('div');

            messageDiv.className = 'foodshare-message ' +
                (sender === 'user' ? 'foodshare-user' : 'foodshare-bot');

            messageDiv.textContent = message;

            messages.appendChild(messageDiv);
            messages.scrollTop = messages.scrollHeight;

            return messageDiv;
        }

        // Send message to Laravel chatbot
        chatForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            const message = chatInput.value.trim();

            if (!message || sendButton.disabled) {
                return;
            }

            addMessage(message, 'user');

            chatInput.value = '';
            sendButton.disabled = true;

            const loadingMessage = addMessage('Thinking...', 'bot');

            try {

                const response = await fetch(chatbotUrl, {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },

                    body: JSON.stringify({
                        message: message
                    })
                });

                const data = await response.json();

                loadingMessage.textContent = response.ok
                    ? (data.reply || 'Sorry, I could not generate a reply.')
                    : (data.reply || 'Sorry, something went wrong. Please try again.');

            } catch (error) {

                loadingMessage.textContent =
                    'Unable to connect. Please try again later.';

            }

            sendButton.disabled = false;
            chatInput.focus();
            messages.scrollTop = messages.scrollHeight;

        });

    });
    </script>

</body>
</html>
