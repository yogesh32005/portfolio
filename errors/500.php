<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>500 - Server Error</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* 🔥 Glitch Effect */
        .glitch {
            position: relative;
            color: #ef4444;
            font-size: 6rem;
            font-weight: bold;
            animation: glitch 1s infinite;
        }

        @keyframes glitch {
            0% { text-shadow: 2px 2px #00ffff, -2px -2px #ff00ff; }
            25% { text-shadow: -2px 2px #00ffff, 2px -2px #ff00ff; }
            50% { text-shadow: 2px -2px #00ffff, -2px 2px #ff00ff; }
            75% { text-shadow: -2px -2px #00ffff, 2px 2px #ff00ff; }
            100% { text-shadow: 2px 2px #00ffff, -2px -2px #ff00ff; }
        }

        /* 🌌 Animated Background */
        .bg-animated {
            background: linear-gradient(-45deg, #0f172a, #020617, #1e293b, #020617);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ✨ Floating dots */
        .dot {
            position: absolute;
            width: 6px;
            height: 6px;
            background: #38bdf8;
            border-radius: 50%;
            opacity: 0.5;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>

<body class="bg-animated text-white flex items-center justify-center min-h-screen overflow-hidden">

<!-- Floating particles -->
<div class="absolute top-10 left-10 dot"></div>
<div class="absolute top-1/3 left-1/4 dot"></div>
<div class="absolute bottom-20 right-10 dot"></div>
<div class="absolute bottom-1/4 right-1/3 dot"></div>

<div class="text-center px-6 max-w-xl relative z-10">

    <!-- 🔥 Glitch 500 -->
    <h1 class="glitch mb-4">500</h1>

    <!-- Title -->
    <h2 class="text-2xl sm:text-3xl font-semibold mb-3">
        Internal Server Error ⚠️
    </h2>

    <!-- Description -->
    <p class="text-gray-400 mb-6 text-sm sm:text-base leading-relaxed">
        Something broke on the server... 😬<br>
        We're fixing it. Try again or go back safely.
    </p>

    <!-- Buttons -->
    <div class="flex flex-col sm:flex-row justify-center gap-3">

        <a href="/my-portfolio/public/"
           class="px-6 py-3 bg-blue-500 hover:bg-blue-600 rounded-lg transition transform hover:scale-105">
            ⬅ Go Home
        </a>

        <button onclick="location.reload()"
                class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-lg transition transform hover:scale-105">
            🔄 Retry
        </button>

    </div>

</div>

</body>
</html>